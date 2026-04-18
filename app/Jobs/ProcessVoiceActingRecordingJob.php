<?php

namespace App\Jobs;

use App\Models\VoiceActingRecording;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class ProcessVoiceActingRecordingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /** Không retry: một lần fail là dừng (tránh MaxAttemptsExceededException sau nhiều vòng). */
    public int $tries = 1;

    public function __construct(public string $recordingId)
    {
    }

    public function handle(): void
    {
        /** @var VoiceActingRecording|null $rec */
        $rec = VoiceActingRecording::query()->find($this->recordingId);
        if (! $rec) {
            return;
        }

        if (! $rec->tmp_webm_path) {
            $rec->update([
                'status' => 'error',
                'error_message' => 'Thiếu file ghi âm tạm.',
            ]);
            return;
        }

        $rec->update(['status' => 'processing', 'error_message' => null]);

        $absWebmPath = Storage::disk('local')->path($rec->tmp_webm_path);
        if (! file_exists($absWebmPath)) {
            $rec->update([
                'status' => 'error',
                'error_message' => 'Không tìm thấy file ghi âm tạm.',
            ]);
            return;
        }

        $tmpDir = dirname($rec->tmp_webm_path);
        $base = pathinfo($rec->tmp_webm_path, PATHINFO_FILENAME);
        $tmpMp4Path = $tmpDir.'/'.$base.'.mp4';
        $absMp4Path = Storage::disk('local')->path($tmpMp4Path);

        $ffmpegWhich = new Process(['which', 'ffmpeg']);
        $ffmpegWhich->run();
        if (! $ffmpegWhich->isSuccessful()) {
            $rec->update([
                'status' => 'error',
                'error_message' => 'Server thiếu ffmpeg để convert mp4.',
            ]);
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
            $rec->update([
                'status' => 'error',
                'error_message' => 'Convert mp4 thất bại. '.$process->getErrorOutput(),
            ]);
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
            $rec->update([
                'status' => 'error',
                'error_message' => 'Upload mp4 thất bại.',
            ]);
            return;
        }

        $expiresAt = now()->addMinutes(3);
        DeleteVoiceActingRecordingJob::dispatch($disk, $publicKey)->delay($expiresAt);

        $rec->update([
            'status' => 'done',
            'output_disk' => $disk,
            'output_key' => $publicKey,
            'output_url' => Storage::disk($disk)->url($publicKey),
            'expires_at' => $expiresAt,
        ]);

        // Cleanup local tmp files
        Storage::disk('local')->delete([$rec->tmp_webm_path, $tmpMp4Path]);
    }
}

