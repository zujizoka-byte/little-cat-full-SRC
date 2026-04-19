<?php

namespace App\Jobs;

use App\Models\VoiceActingRecording;
use App\Support\Filesystem\PublicAssetUrl;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class ProcessVoiceActingRecordingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /** Không retry logic nghiệp vụ — mỗi lần dispatch chỉ một “vòng” xử lý. */
    public int $tries = 1;

    /**
     * Worker sẽ kill job sau N giây — phải nhỏ hơn {@see config('queue.connections.database.retry_after')}.
     * FFmpeg đặt timeout 300s + upload S3 + margin.
     */
    public int $timeout = 600;

    public function __construct(public string $recordingId) {}

    /**
     * @return array<int, object>
     */
    public function middleware(): array
    {
        return [
            (new WithoutOverlapping('voice-acting-'.$this->recordingId))
                ->releaseAfter(60)
                ->expireAfter(7200),
        ];
    }

    public function handle(): void
    {
        /** @var VoiceActingRecording|null $rec */
        $rec = VoiceActingRecording::query()->find($this->recordingId);
        if (! $rec) {
            $this->notifySlackFailure('Không tìm thấy recording', 'VoiceActingRecording id không tồn tại.', null);

            return;
        }

        if (! $rec->tmp_webm_path) {
            $this->markRecordingError($rec, 'Thiếu file ghi âm tạm.');

            return;
        }

        $rec->update(['status' => 'processing', 'error_message' => null]);

        $absWebmPath = Storage::disk('local')->path($rec->tmp_webm_path);
        if (! file_exists($absWebmPath)) {
            $this->markRecordingError($rec, 'Không tìm thấy file ghi âm tạm.');

            return;
        }

        $tmpDir = dirname($rec->tmp_webm_path);
        $base = pathinfo($rec->tmp_webm_path, PATHINFO_FILENAME);
        $tmpMp4Path = $tmpDir.'/'.$base.'.mp4';
        $absMp4Path = Storage::disk('local')->path($tmpMp4Path);

        $ffmpegWhich = new Process(['which', 'ffmpeg']);
        $ffmpegWhich->run();
        if (! $ffmpegWhich->isSuccessful()) {
            $this->markRecordingError($rec, 'Server thiếu ffmpeg để convert mp4.');

            return;
        }

        $logoPath = base_path('resources/js/assets/img/logo.png');
        $watermarkText = 'Học Lồng Tiếng Tại LittleCat.vn';

        $ffmpegArgs = [
            'ffmpeg',
            '-y',
            '-hide_banner',
            '-loglevel',
            'error',
            '-i',
            $absWebmPath,
        ];

        if (is_file($logoPath)) {
            // Overlay logo (top-left) + simple text watermark.
            $ffmpegArgs[] = '-i';
            $ffmpegArgs[] = $logoPath;
            $ffmpegArgs[] = '-filter_complex';
            // Draw text first, then overlay logo last so logo is the topmost layer.
            $ffmpegArgs[] = '[0:v]drawtext=text=\''.$watermarkText.'\':x=16:y=120:fontsize=30:fontcolor=white:box=1:boxcolor=black@0.35:boxborderw=10[txt];[1:v]scale=300:-1[logo];[txt][logo]overlay=16:16:format=auto[v]';
            $ffmpegArgs[] = '-map';
            $ffmpegArgs[] = '[v]';
            $ffmpegArgs[] = '-map';
            $ffmpegArgs[] = '0:a?';
        } else {
            // Text watermark only (in case logo path isn't available on the server).
            $ffmpegArgs[] = '-vf';
            $ffmpegArgs[] = 'drawtext=text=\''.$watermarkText.'\':x=16:y=16:fontsize=30:fontcolor=white:box=1:boxcolor=black@0.35:boxborderw=10';
        }

        $ffmpegArgs = array_merge($ffmpegArgs, [
            '-c:v',
            'libx264',
            '-preset',
            'veryfast',
            // "Vừa phải": ổn định chất lượng & tốc độ trên CPU (CRF càng cao càng nhẹ).
            '-crf',
            '24',
            '-pix_fmt',
            'yuv420p',
            '-c:a',
            'aac',
            '-b:a',
            '96k',
            // Improve playback UX for downloaded MP4 (moov atom first).
            '-movflags',
            '+faststart',
            $absMp4Path,
        ]);

        $process = new Process($ffmpegArgs);
        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful() || ! file_exists($absMp4Path)) {
            $detail = 'Convert mp4 thất bại. '.$process->getErrorOutput();
            $this->markRecordingError($rec, mb_substr($detail, 0, 65535));

            return;
        }

        $publicKey = 'Stories/voice-acting-recordings/'.trim((string) $rec->user_id, '/').'/'.$base.'.mp4';

        $hasS3Config = config('filesystems.disks.vietnix.key') && config('filesystems.disks.vietnix.secret');
        $disk = app()->environment('local') ? 'public' : ($hasS3Config ? 'vietnix' : 'public');

        $stream = fopen($absMp4Path, 'r');
        $written = Storage::disk($disk)->put($publicKey, $stream, [
            'visibility' => 'public',
            'ContentType' => 'video/mp4',
        ]);
        if (is_resource($stream)) {
            fclose($stream);
        }

        if ($written === false) {
            $this->markRecordingError($rec, 'Upload mp4 thất bại.');

            return;
        }

        try {
            Storage::disk($disk)->setVisibility($publicKey, 'public');
        } catch (\Throwable) {
            // Disk không hỗ trợ visibility (hoặc provider đã public mặc định).
        }

        $expiresAt = now()->addMinutes(3);
        DeleteVoiceActingRecordingJob::dispatch($disk, $publicKey)->delay($expiresAt);

        $publicUrl = PublicAssetUrl::forDisk($disk, $publicKey);

        $rec->update([
            'status' => 'done',
            'output_disk' => $disk,
            'output_key' => $publicKey,
            'output_url' => $publicUrl,
            'expires_at' => $expiresAt,
        ]);

        $this->notifySlackSuccess($publicUrl, $disk, $publicKey, $rec);

        // Cleanup local tmp files
        Storage::disk('local')->delete([$rec->tmp_webm_path, $tmpMp4Path]);
    }

    /**
     * Job thất bại do exception / timeout / vượt tries (không chạy khi handle() return bình thường sau markRecordingError).
     */
    public function failed(\Throwable $exception): void
    {
        $this->notifySlackFailure(
            'ProcessVoiceActingRecordingJob failed (queue)',
            $exception->getMessage(),
            $exception->getTraceAsString()
        );
    }

    private function markRecordingError(VoiceActingRecording $rec, string $errorMessage): void
    {
        $rec->update([
            'status' => 'error',
            'error_message' => $errorMessage,
        ]);

        $this->notifySlackFailure('Voice acting xử lý lỗi', $errorMessage, null);
    }

    private function notifySlackSuccess(string $publicUrl, string $diskName, string $objectKey, VoiceActingRecording $rec): void
    {
        $webhook = config('services.slack.voice_acting_webhook');
        if (empty($webhook) || ! is_string($webhook)) {
            return;
        }

        $lines = [
            '*Voice acting — đã tạo video & upload xong*',
            '*Recording ID:* `'.$this->recordingId.'`',
            '*User ID:* `'.$rec->user_id.'`',
            '*Lesson ID:* `'.$rec->lesson_id.'`',
            '*Disk:* `'.$diskName.'`',
            '*Object key:* `'.$this->truncateForSlack($objectKey, 900).'`',
            '*URL:* '.$publicUrl,
            '*App:* '.config('app.name').' (`'.config('app.env').'`)',
        ];

        try {
            Http::timeout(10)
                ->acceptJson()
                ->asJson()
                ->post($webhook, [
                    'text' => implode("\n", $lines),
                ]);
        } catch (\Throwable $e) {
            Log::warning('Slack voice_acting_webhook success notify failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function notifySlackFailure(string $title, string $message, ?string $trace): void
    {
        $webhook = config('services.slack.voice_acting_webhook');
        if (empty($webhook) || ! is_string($webhook)) {
            return;
        }

        $lines = [
            '*'.$title.'*',
            '*Recording ID:* `'.$this->recordingId.'`',
            '*App:* '.config('app.name').' (`'.config('app.env').'`)',
            '*Chi tiết:* '.$this->truncateForSlack($message, 2800),
        ];

        $rec = VoiceActingRecording::query()->find($this->recordingId);
        if ($rec) {
            $lines[] = '*User ID:* `'.$rec->user_id.'`';
            $lines[] = '*Lesson ID:* `'.$rec->lesson_id.'`';
        }

        if ($trace !== null && $trace !== '' && config('app.debug')) {
            $lines[] = '```'.$this->truncateForSlack($trace, 1500).'```';
        }

        $payload = [
            'text' => implode("\n", $lines),
        ];

        try {
            Http::timeout(10)
                ->acceptJson()
                ->asJson()
                ->post($webhook, $payload);
        } catch (\Throwable $e) {
            Log::warning('Slack voice_acting_webhook request failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function truncateForSlack(string $text, int $maxBytes): string
    {
        if (strlen($text) <= $maxBytes) {
            return $text;
        }

        return substr($text, 0, $maxBytes - 20).'… [truncated]';
    }
}
