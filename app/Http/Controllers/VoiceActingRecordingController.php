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

    /**
     * Phát trực tiếp (inline) qua cùng origin — dùng cho <video> (nhất là Safari iOS: cần HTTP 206 + Range).
     */
    public function view(Course $course, Lesson $lesson, VoiceActingRecording $recording, Request $request)
    {
        $this->assertRecordingFileStreamable($course, $lesson, $recording, $request);

        $filename = 'long-tieng-lesson-'.(int) $lesson->id.'.mp4';

        return $this->recordingFileStreamResponse($request, $recording, $filename);
    }

    private function assertRecordingFileStreamable(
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

    /**
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function recordingFileStreamResponse(
        Request $request,
        VoiceActingRecording $recording,
        string $filename
    ) {
        $disk = Storage::disk($recording->output_disk);
        $size = $this->resolveRecordingFileSize($disk, $recording);

        $baseHeaders = [
            'Content-Type' => 'video/mp4',
            'Cache-Control' => 'private, no-store',
            'Accept-Ranges' => 'bytes',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ];

        if ($request->isMethod('HEAD')) {
            if ($size !== null && $size > 0) {
                $baseHeaders['Content-Length'] = (string) $size;
            }

            return response('', 200, $baseHeaders);
        }

        if ($size === null || $size <= 0) {
            if (! $this->canStreamRecording($disk, $recording)) {
                abort(404, 'File không khả dụng.');
            }
            if ($request->hasHeader('Range')) {
                abort(503, 'Không xác định được dung lượng file để phát với từng phần (Range).');
            }
            $streamBody = function () use ($disk, $recording) {
                $this->outputRecordingToPhpOutput(
                    $disk,
                    $recording,
                    null,
                    null,
                    null,
                    (string) $recording->output_url
                );
            };

            return response()->stream($streamBody, 200, $baseHeaders);
        }

        $rangeHeader = $request->header('Range', '');

        if (! $request->hasHeader('Range') || $rangeHeader === '' || $rangeHeader === null) {
            $baseHeaders['Content-Length'] = (string) $size;
            $streamBody = function () use ($disk, $recording) {
                $this->outputRecordingToPhpOutput($disk, $recording, null, null, null, (string) $recording->output_url);
            };

            return response()->stream($streamBody, 200, $baseHeaders);
        }

        $parsed = $this->parseRequestByteRange($rangeHeader, $size);
        if ($parsed === 'unsatisfiable') {
            return response('Range Not Satisfiable', 416, [
                'Content-Range' => 'bytes */'.$size,
            ]);
        }
        if ($parsed === null) {
            $baseHeaders['Content-Length'] = (string) $size;

            return response()->stream(function () use ($disk, $recording) {
                $this->outputRecordingToPhpOutput($disk, $recording, null, null, null, (string) $recording->output_url);
            }, 200, $baseHeaders);
        }

        /** @var array{0: int, 1: int} $parsed */
        [$start, $end] = $parsed;
        $contentLength = $end - $start + 1;
        $baseHeaders['Content-Length'] = (string) $contentLength;
        $baseHeaders['Content-Range'] = sprintf('bytes %d-%d/%d', $start, $end, $size);

        $streamBody = function () use ($disk, $recording, $start, $end, $size) {
            $this->outputRecordingToPhpOutput($disk, $recording, $start, $end, $size, (string) $recording->output_url);
        };

        return response()->stream($streamBody, 206, $baseHeaders);
    }

    private function canStreamRecording(Filesystem $disk, VoiceActingRecording $recording): bool
    {
        if ($this->tryOpenDiskReadStream($disk, $recording->output_key) !== null) {
            return true;
        }

        return $this->isTrustedPublicOutputUrl($recording->output_url);
    }

    /**
     * @return int|null  null nếu chưa biết; >0 nếu đo được
     */
    private function resolveRecordingFileSize(Filesystem $disk, VoiceActingRecording $recording): ?int
    {
        try {
            if ($disk->exists($recording->output_key)) {
                $len = $disk->size($recording->output_key);
                if ($len > 0) {
                    return (int) $len;
                }
            }
        } catch (\Throwable) {
        }

        $url = (string) ($recording->output_url ?? '');
        if (! $this->isTrustedPublicOutputUrl($url)) {
            return null;
        }

        return $this->httpResourceLength($url);
    }

    private function httpResourceLength(?string $url): ?int
    {
        if (! $url) {
            return null;
        }

        try {
            $client = new Client([
                'timeout' => 30,
                'connect_timeout' => 15,
                'http_errors' => false,
            ]);
            $head = $client->head($url);
            $cl = (int) $head->getHeaderLine('Content-Length');
            if ($cl > 0) {
                return $cl;
            }
        } catch (\Throwable) {
        }

        return null;
    }

    /**
     * @return 'unsatisfiable'|null|array{0: int, 1: int}
     */
    private function parseRequestByteRange(string $range, int $size): array|string|null
    {
        if (! str_starts_with($range, 'bytes=')) {
            return null;
        }
        $spec = trim(substr($range, 6));
        if (str_contains($spec, ',')) {
            $spec = trim(explode(',', $spec, 2)[0]);
        }
        if ($spec === '' || $size <= 0) {
            return null;
        }
        if (str_starts_with($spec, '-')) {
            $suffix = (int) trim(substr($spec, 1), ' ');
            if ($suffix <= 0) {
                return 'unsatisfiable';
            }
            $start = max(0, $size - $suffix);
            $end = $size - 1;

            return [$start, $end];
        }
        if (str_ends_with($spec, '-')) {
            $start = (int) rtrim($spec, '-');
            if ($start >= $size) {
                return 'unsatisfiable';
            }
            $end = $size - 1;

            return [$start, $end];
        }
        $parts = explode('-', $spec, 2);
        if (count($parts) < 2) {
            return null;
        }
        $start = (int) $parts[0];
        $end = (int) $parts[1];
        if ($start > $end) {
            return 'unsatisfiable';
        }
        if ($start >= $size) {
            return 'unsatisfiable';
        }
        $end = min($end, $size - 1);
        if ($start > $end) {
            return 'unsatisfiable';
        }

        return [$start, $end];
    }

    private function outputRecordingToPhpOutput(
        Filesystem $disk,
        VoiceActingRecording $recording,
        ?int $rangeStart,
        ?int $rangeEnd,
        ?int $totalSize,
        ?string $urlFallback
    ): void {
        $stream = $this->tryOpenDiskReadStream($disk, $recording->output_key);
        if (is_resource($stream)) {
            $meta = @stream_get_meta_data($stream);
            $seekable = (bool) ($meta['seekable'] ?? false);
            if ($rangeStart !== null && $rangeEnd !== null) {
                if ($seekable && fseek($stream, (int) $rangeStart, SEEK_SET) === 0) {
                    $length = (int) ($rangeEnd - $rangeStart + 1);
                    $out = fopen('php://output', 'wb');
                    if ($out === false) {
                        fclose($stream);
                        throw new HttpException(500, 'Không ghi được response.');
                    }
                    $remaining = $length;
                    try {
                        while ($remaining > 0) {
                            $read = (int) min(512 * 1024, $remaining);
                            $buf = @fread($stream, $read);
                            if ($buf === false || $buf === '') {
                                break;
                            }
                            if (fwrite($out, $buf) === false) {
                                break;
                            }
                            $remaining -= strlen($buf);
                        }
                    } finally {
                        fclose($out);
                    }
                    fclose($stream);

                    return;
                }
                fclose($stream);
                $this->outputRecordingViaUrlRange($urlFallback, (int) $rangeStart, (int) $rangeEnd, $totalSize);

                return;
            }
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
            fclose($stream);

            return;
        }

        if (! $this->isTrustedPublicOutputUrl($urlFallback)) {
            throw new HttpException(404, 'File không khả dụng.');
        }
        if ($rangeStart !== null && $rangeEnd !== null) {
            $this->outputRecordingViaUrlRange($urlFallback, $rangeStart, $rangeEnd, $totalSize);

            return;
        }
        $this->streamMp4FromUrlToOutput((string) $urlFallback);
    }

    private function outputRecordingViaUrlRange(
        string $url,
        int $start,
        int $end,
        ?int $knownTotal
    ): void {
        if (! $this->isTrustedPublicOutputUrl($url)) {
            throw new HttpException(404, 'File không khả dụng.');
        }
        $client = new Client([
            'timeout' => 900,
            'connect_timeout' => 45,
            'http_errors' => false,
        ]);
        $headerRange = 'bytes='.$start.'-'.$end;
        $response = $client->get($url, [
            'stream' => true,
            'headers' => [
                'Range' => $headerRange,
            ],
        ]);
        if (! in_array($response->getStatusCode(), [200, 206], true)) {
            throw new HttpException(502, 'Phạm vi byte không lấy được từ storage (HTTP '.$response->getStatusCode().').');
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
