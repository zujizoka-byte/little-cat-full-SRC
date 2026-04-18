<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessVoiceActingRecordingJob;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\VoiceActingRecording;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        $rec = VoiceActingRecording::query()->create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'status' => 'queued',
            'tmp_webm_path' => $tmpWebmPath,
        ]);

        ProcessVoiceActingRecordingJob::dispatch((string) $rec->id);

        return response()->json([
            'success' => true,
            'message' => 'Đã nhận bản ghi. Đang xử lý...',
            'recording_id' => (string) $rec->id,
            'status' => $rec->status,
        ]);
    }

    public function status(Course $course, Lesson $lesson, VoiceActingRecording $recording, Request $request)
    {
        if ((string) $lesson->course_id !== (string) $course->id) {
            abort(404);
        }

        if ((string) $recording->lesson_id !== (string) $lesson->id) {
            abort(404);
        }

        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        if ((string) $recording->user_id !== (string) $user->id) {
            abort(403);
        }

        return response()->json([
            'success' => true,
            'recording_id' => (string) $recording->id,
            'status' => (string) $recording->status,
            'message' => $recording->error_message,
            'url' => $recording->output_url,
            'expires_at' => $recording->expires_at?->toIso8601String(),
        ]);
    }

    public function download(Course $course, Lesson $lesson, VoiceActingRecording $recording, Request $request)
    {
        if ((string) $lesson->course_id !== (string) $course->id) {
            abort(404);
        }

        if ((string) $recording->lesson_id !== (string) $lesson->id) {
            abort(404);
        }

        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        if ((string) $recording->user_id !== (string) $user->id) {
            abort(403);
        }

        if ($recording->status !== 'done' || ! $recording->output_disk || ! $recording->output_key) {
            abort(404);
        }

        $disk = Storage::disk($recording->output_disk);

        if (! $disk->exists($recording->output_key)) {
            abort(404);
        }

        $filename = 'long-tieng-lesson-'.(int) $lesson->id.'.mp4';

        // Stream qua app (attachment) — dùng octet-stream để trình duyệt ưu tiên tải file, không xem inline.
        return response()->streamDownload(function () use ($disk, $recording) {
            $stream = $disk->readStream($recording->output_key);
            if (! is_resource($stream)) {
                return;
            }

            try {
                $out = fopen('php://output', 'wb');
                if ($out === false) {
                    return;
                }
                try {
                    stream_copy_to_stream($stream, $out);
                } finally {
                    fclose($out);
                }
            } finally {
                fclose($stream);
            }
        }, $filename, [
            'Content-Type' => 'application/octet-stream',
        ]);
    }
}
