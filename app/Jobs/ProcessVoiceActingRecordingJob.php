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

        $process = new Process([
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

