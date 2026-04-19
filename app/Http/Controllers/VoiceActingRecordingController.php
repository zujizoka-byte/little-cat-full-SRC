<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessVoiceActingRecordingJob;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\VoiceActingRecording;
use App\Support\Slack\VoiceActingSlack;
use GuzzleHttp\Client;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\HttpException;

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

        $slackLines = [
            'Là User có tên là "'.$userDisplayName.'" vừa lồng tiếng xong và đang gửi yêu cầu xử lý video.',
            '*Recording ID:* `'.$rec->id.'`',
            '*Bài học:* '.$lessonTitle,
            '*Khóa học:* '.$courseTitle,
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

        $filename = 'long-tieng-lesson-'.(int) $lesson->id.'.mp4';

        $disk = Storage::disk($recording->output_disk);

        $downloadHeaders = [
            // Dùng đúng MIME — một số player/OS coi octet-stream khác với file mở từ URL S3.
            'Content-Type' => 'video/mp4',
            'Cache-Control' => 'private, no-store',
            'Accept-Ranges' => 'bytes',
        ];

        try {
            if ($disk->exists($recording->output_key)) {
                $len = $disk->size($recording->output_key);
                if ($len > 0) {
                    $downloadHeaders['Content-Length'] = (string) $len;
                }
            }
        } catch (\Throwable) {
            // Không gửi Content-Length nếu adapter không hỗ trợ / lỗi mạng.
        }

        // Stream qua app (attachment). Nếu Flysystem/S3 báo không tồn tại nhưng file public vẫn mở được bằng URL,
        // fallback đọc từ output_url (HTTP) — tránh tải rỗng / 404.
        return response()->streamDownload(function () use ($disk, $recording) {
            $stream = $this->tryOpenDiskReadStream($disk, $recording->output_key);
            if (is_resource($stream)) {
                try {
                    $out = fopen('php://output', 'wb');
                    if ($out === false) {
                        fclose($stream);

                        throw new HttpException(500, 'Không ghi được response.');
                    }
                    try {
                        stream_copy_to_stream($stream, $out);
                    } finally {
                        fclose($out);
                    }
                } finally {
                    fclose($stream);
                }

                return;
            }

            if (! $this->isTrustedPublicOutputUrl($recording->output_url)) {
                throw new HttpException(404, 'File không khả dụng.');
            }

            $this->streamMp4FromUrlToOutput((string) $recording->output_url);
        }, $filename, $downloadHeaders);
    }

    /**
     * @return resource|null
     */
    private function tryOpenDiskReadStream(Filesystem $disk, string $key)
    {
        try {
            $stream = $disk->readStream($key);

            return is_resource($stream) ? $stream : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function isTrustedPublicOutputUrl(?string $url): bool
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($host === '' || ! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $trustedHosts = array_filter([
            parse_url((string) config('app.url'), PHP_URL_HOST),
            parse_url((string) config('filesystems.disks.vietnix.url'), PHP_URL_HOST),
            parse_url((string) config('filesystems.disks.vietnix.endpoint'), PHP_URL_HOST),
        ]);

        foreach ($trustedHosts as $trusted) {
            if ($trusted !== null && $trusted !== '' && strcasecmp($host, $trusted) === 0) {
                return true;
            }
        }

        if (str_ends_with($host, '.vietnix.cloud')) {
            return true;
        }

        return false;
    }

    private function streamMp4FromUrlToOutput(string $url): void
    {
        $client = new Client([
            'timeout' => 900,
            'connect_timeout' => 45,
            'http_errors' => false,
        ]);

        $response = $client->get($url, ['stream' => true]);

        if ($response->getStatusCode() !== 200) {
            throw new HttpException(502, 'Không đọc được file từ URL public (HTTP '.$response->getStatusCode().').');
        }

        $body = $response->getBody();

        while (! $body->eof()) {
            echo $body->read(512 * 1024);
            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();
        }
    }
}
