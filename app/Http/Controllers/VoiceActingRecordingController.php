<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Models\VoiceActingRecording;
use App\Support\Filesystem\PublicAssetUrl;
use App\Support\Slack\VoiceActingSlack;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class VoiceActingRecordingController extends Controller
{
    /**
     * Lưu WebM công khai trực tiếp, không hàng đợi convert MP4
     * (job {@see \App\Jobs\ProcessVoiceActingRecordingJob} vẫn tồn tại cho tương lai / chạy tay).
     */
    public function store(Course $course, Lesson $lesson, Request $request): JsonResponse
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

        $absWebmPath = Storage::disk('local')->path($tmpWebmPath);
        if (! is_file($absWebmPath)) {
            $rec->update([
                'status' => 'error',
                'error_message' => 'Không tìm thấy file upload tạm.',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy file upload tạm.',
            ], 500);
        }

        $webmKey = 'Stories/voice-acting-recordings/'.trim((string) $user->id, '/').'/'.$base.'.webm';
        $disk = 'public';

        try {
            $this->prepareLocalPublicDirectoryForKey($webmKey);
            @chmod($absWebmPath, 0777);

            $webmStream = fopen($absWebmPath, 'rb');
            $written = Storage::disk($disk)->put($webmKey, $webmStream, [
                'visibility' => 'public',
                'ContentType' => 'video/webm',
            ]);
            if (is_resource($webmStream)) {
                fclose($webmStream);
            }

            if ($written === false) {
                throw new RuntimeException('Storage::put WebM thất bại.');
            }

            try {
                Storage::disk($disk)->setVisibility($webmKey, 'public');
            } catch (Throwable) {
            }

            $rec->update([
                'status' => 'done',
                'error_message' => null,
                'output_disk' => $disk,
                'output_key' => null,
                'output_url' => null,
                'output_webm_key' => $webmKey,
                'tmp_webm_path' => null,
                'expires_at' => null,
            ]);

            Storage::disk('local')->delete($tmpWebmPath);
        } catch (Throwable $e) {
            try {
                Storage::disk('local')->delete($tmpWebmPath);
            } catch (Throwable) {
            }
            try {
                if (isset($webmKey)) {
                    Storage::disk($disk)->delete($webmKey);
                }
            } catch (Throwable) {
            }
            $rec->refresh();
            $rec->update([
                'status' => 'error',
                'error_message' => mb_substr('Lưu WebM: '.$e->getMessage(), 0, 65535),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Lưu bản lồng tiếng thất bại. Vui lòng thử lại.',
            ], 500);
        }

        $this->sendSlackWebmSaved($rec, $user, $lesson, $course, $webmKey, $disk);

        $rec->refresh();
        $listUrl = route('profile.voice-actings', [], true);

        return response()->json([
            'success' => true,
            'message' => 'Đã lưu bản lồng tiếng. Vào mục Danh sách lồng tiếng (hồ sơ) để xem lại bằng file WebM.',
            'recording_id' => (string) $rec->id,
            'status' => (string) $rec->status,
            'profile_voice_actings_url' => $listUrl,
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

        $playUrl = $recording->voice_acting_webm_url ?? $recording->voice_acting_url;

        return response()->json([
            'success' => true,
            'recording_id' => (string) $recording->id,
            'status' => (string) $recording->status,
            'message' => $recording->error_message,
            'url' => $recording->output_url,
            'play_url' => $playUrl,
            'expires_at' => $recording->expires_at?->toIso8601String(),
        ]);
    }

    /**
     * Xác thực quyền xem rồi redirect thẳng tới file public trên current domain.
     */
    public function view(Course $course, Lesson $lesson, VoiceActingRecording $recording, Request $request): RedirectResponse
    {
        $this->assertRecordingFileAccessible($course, $lesson, $recording, $request);

        $key = $this->publicObjectKey($recording);
        if ($key === null) {
            abort(404);
        }

        return redirect(PublicAssetUrl::forDisk(
            (string) $recording->output_disk,
            $key
        ));
    }

    private function publicObjectKey(VoiceActingRecording $recording): ?string
    {
        $mp4 = trim((string) ($recording->output_key ?? ''));
        if ($mp4 !== '') {
            return $mp4;
        }
        $webm = trim((string) ($recording->output_webm_key ?? ''));

        return $webm !== '' ? $webm : null;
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

        if ($recording->status !== 'done' || ! $recording->output_disk) {
            abort(404);
        }

        if ($this->publicObjectKey($recording) === null) {
            abort(404);
        }

        if ($recording->is_expired) {
            abort(404);
        }
    }

    private function prepareLocalPublicDirectoryForKey(string $publicKey): void
    {
        $targetDirectory = dirname(Storage::disk('public')->path($publicKey));
        File::ensureDirectoryExists($targetDirectory, 0777, true);
        @chmod($targetDirectory, 0777);
    }

    private function sendSlackWebmSaved(
        VoiceActingRecording $rec,
        User $user,
        Lesson $lesson,
        Course $course,
        string $webmKey,
        string $disk
    ): void {
        $userDisplayName = trim((string) $user->name) !== ''
            ? (string) $user->name
            : '#'.$user->id;

        $lessonTitle = trim((string) $lesson->name) !== '' ? (string) $lesson->name : '`'.$lesson->id.'`';
        $courseTitle = trim((string) $course->name) !== '' ? (string) $course->name : '`'.$course->id.'`';
        $at = now()
            ->timezone((string) config('app.timezone'))
            ->format('d/m/Y H:i:s');

        $url = PublicAssetUrl::forDisk($disk, $webmKey);

        $lines = [
            'User "'.$userDisplayName.'" vừa lưu bản lồng tiếng (WebM) — không hàng đợi convert.',
            '*Recording ID:* `'.(string) $rec->id.'`',
            '*Bài học:* '.$lessonTitle,
            '*Khóa học:* '.$courseTitle,
            '*Lúc:* '.$at,
            '*URL WebM:* `'.$url.'`',
            '*App:* '.config('app.name').' (`'.config('app.env').'`)',
        ];
        VoiceActingSlack::sendText(implode("\n", $lines));
    }
}
