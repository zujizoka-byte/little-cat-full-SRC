<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Jobs\DeleteVoiceActingRecordingJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class VoiceActingRecordingController extends Controller
{
    public function store(Course $course, Lesson $lesson, Request $request)
    {
        if ((string) $lesson->course_id !== (string) $course->id) {
            abort(404);
        }

        $request->validate([
            'recording' => ['required', 'file', 'max:512000'], // ~500MB
        ]);

        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        $uploaded = $request->file('recording');

        $tmpDir = 'voice_acting_recordings/tmp/'.trim((string) $user->id, '/');
        $base = 'lesson-'.$lesson->id.'-'.now()->format('Ymd-His').'-'.bin2hex(random_bytes(4));
        $tmpWebmPath = $uploaded->storeAs($tmpDir, $base.'.webm', 'local');
        $absWebmPath = Storage::disk('local')->path($tmpWebmPath);

        $tmpMp4Path = $tmpDir.'/'.$base.'.mp4';
        $absMp4Path = Storage::disk('local')->path($tmpMp4Path);

        $ffmpegWhich = new Process(['which', 'ffmpeg']);
        $ffmpegWhich->run();
        if (! $ffmpegWhich->isSuccessful()) {
            return response()->json([
                'success' => false,
                'message' => 'Server thiếu ffmpeg để convert mp4.',
            ], 500);
        }

        // Convert webm -> mp4 (H.264 + AAC). Keep it broadly compatible.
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
            '-pix_fmt',
            'yuv420p',
            '-c:a',
            'aac',
            '-b:a',
            '128k',
            $absMp4Path,
        ]);
        $process->setTimeout(180);
        $process->run();

        if (! $process->isSuccessful() || ! file_exists($absMp4Path)) {
            return response()->json([
                'success' => false,
                'message' => 'Convert mp4 thất bại. '.$process->getErrorOutput(),
            ], 500);
        }

        $publicKey = 'Stories/voice-acting-recordings/'.trim((string) $user->id, '/').'/'.$base.'.mp4';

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
            return response()->json([
                'success' => false,
                'message' => 'Upload mp4 thất bại.',
            ], 500);
        }

        $expiresAt = now()->addMinutes(3);
        // Best-effort auto delete after 3 minutes (requires queue worker to run).
        DeleteVoiceActingRecordingJob::dispatch($disk, $publicKey)->delay($expiresAt);

        // Best-effort cleanup
        Storage::disk('local')->delete([$tmpWebmPath, $tmpMp4Path]);

        return response()->json([
            'success' => true,
            'message' => 'Upload thành công.',
            'disk' => $disk,
            'key' => $publicKey,
            'url' => Storage::disk($disk)->url($publicKey),
            'expires_at' => $expiresAt->toIso8601String(),
        ]);
    }
}

