<?php

namespace App\Jobs;

use App\Models\Lesson;
use App\Models\User;
use App\Models\VoiceActingRecording;
use App\Support\Filesystem\PublicAssetUrl;
use App\Support\Slack\VoiceActingSlack;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

/**
 * Convert WebM → MP4 + lưu công khai; trước đây được dispatch sau upload.
 * Hiện {@see \App\Http\Controllers\VoiceActingRecordingController::store} lưu WebM
 * trực tiếp — giữ class này để chạy thủ công / tích hợp sau nếu cần lại bước convert.
 */
class ProcessVoiceActingRecordingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /** Không retry logic nghiệp vụ — mỗi lần dispatch chỉ một “vòng” xử lý. */
    public int $tries = 1;

    /**
     * Giây tối đa worker (SIGALRM). 0 = không giới hạn khi {@see config('services.voice_acting.unlimited')}.
     * Nếu có giới hạn: luôn nhỏ hơn {@see config('queue.connections.database.retry_after')} trên prod.
     */
    public int $timeout;

    public function __construct(public string $recordingId)
    {
        if (config('services.voice_acting.unlimited')) {
            $this->timeout = 0;

            return;
        }

        $ffmpeg = max(60, (int) config('services.voice_acting.ffmpeg_timeout', 1800));
        $overhead = max(120, (int) config('services.voice_acting.job_overhead_seconds', 900));
        $this->timeout = $ffmpeg + $overhead;
    }

    /**
     * @return array<int, object>
     */
    public function middleware(): array
    {
        $expireAfter = config('services.voice_acting.unlimited')
            ? max(120, (int) config('services.voice_acting.overlap_lock_seconds', 604800))
            : 7200;

        return [
            (new WithoutOverlapping('voice-acting-'.$this->recordingId))
                ->releaseAfter(60)
                ->expireAfter($expireAfter),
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

        // Không watermark / logo — encode trực tiếp để nhanh hơn (tránh filter_complex + drawtext).
        $ffmpegArgs = [
            'ffmpeg',
            '-y',
            '-hide_banner',
            '-loglevel',
            'error',
            '-i',
            $absWebmPath,
            '-c:v',
            'libx264',
            '-preset',
            'veryfast',
            '-crf',
            '24',
            '-pix_fmt',
            'yuv420p',
            '-c:a',
            'aac',
            '-b:a',
            '96k',
            '-movflags',
            '+faststart',
            $absMp4Path,
        ];

        $process = new Process($ffmpegArgs);
        if (config('services.voice_acting.unlimited')) {
            $process->setTimeout(null);
        } else {
            $ffmpegTimeout = max(60, (int) config('services.voice_acting.ffmpeg_timeout', 1800));
            $process->setTimeout((float) $ffmpegTimeout);
        }
        $process->run();

        if (! $process->isSuccessful() || ! file_exists($absMp4Path)) {
            $detail = 'Convert mp4 thất bại. '.$process->getErrorOutput();
            $this->markRecordingError($rec, mb_substr($detail, 0, 65535));

            return;
        }

        // Bản gốc WebM: lưu công khai (giữ bản còn tệp tạm sẽ xoá) để phát ở profile.
        $webmKey = 'Stories/voice-acting-recordings/'.trim((string) $rec->user_id, '/').'/'.$base.'.webm';
        $disk = 'public';

        $this->prepareLocalPublicUploadTarget($webmKey, $absWebmPath);

        $webmStream = fopen($absWebmPath, 'rb');
        $writtenWebm = Storage::disk($disk)->put($webmKey, $webmStream, [
            'visibility' => 'public',
            'ContentType' => 'video/webm',
        ]);
        if (is_resource($webmStream)) {
            fclose($webmStream);
        }

        if ($writtenWebm === false) {
            $this->markRecordingError($rec, 'Upload webm công khai thất bại.');

            return;
        }

        try {
            Storage::disk($disk)->setVisibility($webmKey, 'public');
        } catch (\Throwable) {
        }

        // MP4: chuẩn hoá / tương thích nhiều môi trường.
        $publicKey = 'Stories/voice-acting-recordings/'.trim((string) $rec->user_id, '/').'/'.$base.'.mp4';

        $this->prepareLocalPublicUploadTarget($publicKey, $absMp4Path);

        $stream = fopen($absMp4Path, 'rb');
        $written = Storage::disk($disk)->put($publicKey, $stream, [
            'visibility' => 'public',
            'ContentType' => 'video/mp4',
        ]);
        if (is_resource($stream)) {
            fclose($stream);
        }

        if ($written === false) {
            try {
                Storage::disk($disk)->delete($webmKey);
            } catch (\Throwable) {
            }
            $this->markRecordingError($rec, 'Upload mp4 thất bại.');

            return;
        }

        try {
            Storage::disk($disk)->setVisibility($publicKey, 'public');
        } catch (\Throwable) {
            // Disk không hỗ trợ visibility (hoặc provider đã public mặc định).
        }

        $expiresAt = now()->addHours(24);
        DeleteVoiceActingRecordingJob::dispatch($disk, $publicKey)->delay($expiresAt);
        DeleteVoiceActingRecordingJob::dispatch($disk, $webmKey)->delay($expiresAt);

        $publicUrl = PublicAssetUrl::forDisk($disk, $publicKey);

        $rec->update([
            'status' => 'done',
            'output_disk' => $disk,
            'output_key' => $publicKey,
            'output_url' => $publicUrl,
            'output_webm_key' => $webmKey,
            'tmp_webm_path' => null,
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
        $completedAt = $this->formatAppDateTime(now());
        $startedAt = $this->formatAppDateTime($rec->created_at);
        $notificationUrl = $this->toNotificationUrl($publicUrl);

        $lines = [
            '*Voice acting — đã tạo video & upload xong*',
            '*Recording ID:* `'.$this->recordingId.'`',
            '*Người dùng:* '.$this->slackUserDisplay($rec),
            '*Bài học:* '.$this->slackLessonDisplay($rec),
            '*Disk:* `'.$diskName.'`',
            '*Object key:* `'.VoiceActingSlack::truncate($objectKey, 900).'`',
            '*Bắt đầu:* '.($startedAt ?? '—'),
            '*Hoàn thành:* '.($completedAt ?? '—'),
            '*URL:* '.$notificationUrl,
            '*App:* '.config('app.name').' (`'.config('app.env').'`)',
        ];

        VoiceActingSlack::sendText(implode("\n", $lines));
    }

    private function notifySlackFailure(string $title, string $message, ?string $trace): void
    {
        $lines = [
            '*'.$title.'*',
            '*Recording ID:* `'.$this->recordingId.'`',
            '*App:* '.config('app.name').' (`'.config('app.env').'`)',
            '*Chi tiết:* '.VoiceActingSlack::truncate($message, 2800),
        ];

        $rec = VoiceActingRecording::query()->find($this->recordingId);
        if ($rec) {
            $lines[] = '*Người dùng:* '.$this->slackUserDisplay($rec);
            $lines[] = '*Bài học:* '.$this->slackLessonDisplay($rec);
        }

        if ($trace !== null && $trace !== '' && config('app.debug')) {
            $lines[] = '```'.VoiceActingSlack::truncate($trace, 1500).'```';
        }

        VoiceActingSlack::sendText(implode("\n", $lines));
    }

    private function prepareLocalPublicUploadTarget(string $publicKey, string $absMp4Path): void
    {
        $targetDirectory = dirname(Storage::disk('public')->path($publicKey));

        File::ensureDirectoryExists($targetDirectory, 0777, true);

        @chmod($targetDirectory, 0777);
        @chmod($absMp4Path, 0777);
    }

    private function toNotificationUrl(string $url): string
    {
        $trimmed = trim($url);

        if ($trimmed === '') {
            return '—';
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        return rtrim((string) config('app.url'), '/').'/'.ltrim($trimmed, '/');
    }

    private function formatAppDateTime($dateTime): ?string
    {
        if ($dateTime === null) {
            return null;
        }

        return $dateTime->copy()
            ->timezone((string) config('app.timezone'))
            ->format('d/m/Y H:i:s');
    }

    private function slackUserDisplay(VoiceActingRecording $rec): string
    {
        $user = User::query()->find($rec->user_id);
        if (! $user) {
            return '`#'.$rec->user_id.'` (không tìm thấy user)';
        }

        $name = trim((string) $user->name);

        return $name !== '' ? $name : '`#'.$rec->user_id.'`';
    }

    private function slackLessonDisplay(VoiceActingRecording $rec): string
    {
        $lesson = Lesson::query()->find($rec->lesson_id);
        if (! $lesson) {
            return '`'.$rec->lesson_id.'` (không tìm thấy bài học)';
        }

        $name = trim((string) $lesson->name);

        return $name !== '' ? $name : '`'.$rec->lesson_id.'`';
    }
}
