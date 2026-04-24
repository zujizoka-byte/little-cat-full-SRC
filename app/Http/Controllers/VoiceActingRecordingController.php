<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessVoiceActingRecordingJob;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\VoiceActingRecording;
use App\Support\Filesystem\PublicAssetUrl;
use App\Support\Slack\VoiceActingSlack;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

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

        $userDisplayName = trim((string) $user->name) !== ''
            ? (string) $user->name
            : '#'.$user->id;

        $lessonTitle = trim((string) $lesson->name) !== '' ? (string) $lesson->name : '`'.$lesson->id.'`';
        $courseTitle = trim((string) $course->name) !== '' ? (string) $course->name : '`'.$course->id.'`';
        $startedAt = now()
            ->timezone((string) config('app.timezone'))
            ->format('d/m/Y H:i:s');

        $slackLines = [
            'Là User có tên là "'.$userDisplayName.'" vừa lồng tiếng xong và đang gửi yêu cầu xử lý video.',
            '*Recording ID:* `'.$rec->id.'`',
            '*Bài học:* '.$lessonTitle,
            '*Khóa học:* '.$courseTitle,
            '*Bắt đầu:* '.$startedAt,
            '*App:* '.config('app.name').' (`'.config('app.env').'`)',
        ];
        VoiceActingSlack::sendText(implode("\n", $slackLines));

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

    /**
     * Xác thực quyền xem rồi redirect thẳng tới file public trên current domain.
     */
    public function view(Course $course, Lesson $lesson, VoiceActingRecording $recording, Request $request): RedirectResponse
    {
        $this->assertRecordingFileAccessible($course, $lesson, $recording, $request);

        return redirect(PublicAssetUrl::forDisk(
            (string) $recording->output_disk,
            (string) $recording->output_key
        ));
    }

    private function assertRecordingFileAccessible(
        Course $course,
        Lesson $lesson,
        VoiceActingRecording $recording,
        Request $request
    ): void {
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

        if ($recording->is_expired) {
            abort(404);
        }
    }
}
