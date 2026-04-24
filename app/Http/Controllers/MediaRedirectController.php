<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Video;
use App\Models\VoiceActingRecording;
use GuzzleHttp\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MediaRedirectController extends Controller
{
    /**
     * Redirect tới URL video lồng tiếng dựa trên output_key của VoiceActingRecording.
     */
    public function voiceActingRecording(Request $request, VoiceActingRecording $voiceActingRecording)
    {
        if ($voiceActingRecording->is_expired) {
            abort(404);
        }

        $filePath = (string) ($voiceActingRecording->output_key ?? '');

        if ($filePath === '') {
            abort(404);
        }

        $diskName = (string) ($voiceActingRecording->output_disk ?: 'vietnix');

        if ($diskName === 'public' && app()->environment('local') && Storage::disk('public')->exists($filePath)) {
            return redirect()->away(Storage::disk('public')->url($filePath));
        }

        if ($this->shouldProxyVideoForAppleMobile($request)) {
            // return $this->streamMp4ForPreview(
            //     $request,
            //     $diskName,
            //     $filePath,
            //     'voice-acting-recording-'.$voiceActingRecording->id.'.mp4'
            // );

            return redirect()->away(Storage::disk($diskName)->url($filePath));
        }

        if ($diskName === 'public' && app()->environment('local') && Storage::disk('public')->exists($filePath)) {
            return redirect()->away(Storage::disk('public')->url($filePath));
        }

        return redirect()->away(Storage::disk($diskName)->url($filePath));
    }
    /**
     * Redirect tới URL object trên Vietnix / public disk (ảnh khóa học).
     */
    public function courseImage(Course $course): RedirectResponse
    {
        $image = $course->image;
        if ($image === null || $image === '') {
            abort(404);
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return redirect()->away($image);
        }

        if (str_starts_with($image, 'Stories/')) {
            return redirect()->away(Storage::disk('vietnix')->url($image));
        }

        return redirect()->away(Storage::disk('public')->url($image));
    }

    /**
     * Redirect tới URL video trên Vietnix (cần đăng nhập — route có middleware auth).
     */
    public function video(Video $video): RedirectResponse
    {
        if (app()->environment('local') && Storage::disk('public')->exists($video->file_path)) {
            return redirect()->away(Storage::disk('public')->url($video->file_path));
        }

        if (!$video->file_path) {
            abort(404);
        }

        return redirect()->away(Storage::disk('vietnix')->url($video->file_path));
    }

    /**
     * Redirect tới URL voice acting video theo cột videos.voice_acting_file.
     */
    public function voiceActingVideo(Video $video): RedirectResponse
    {
        $voicePath = (string) ($video->voice_acting_file ?? '');

        if (empty($voicePath)) {
            abort(404);
        }

        if (app()->environment('local') && Storage::disk('public')->exists($voicePath)) {
            return redirect()->away(Storage::disk('public')->url($voicePath));
        }

        return redirect()->away(Storage::disk('vietnix')->url($voicePath));
    }

    public function videoSubtitleVtt(Video $video)
    {
        $subtitleVtt = (string) ($video->getRawOriginal('subtitle_vtt') ?? '');
    
        if (empty($subtitleVtt)) {
            abort(404);
        }

        // Local
        if (app()->environment('local') && Storage::disk('public')->exists($subtitleVtt)) {
            $content = Storage::disk('public')->get($subtitleVtt);

            return response($content, 200)
                ->header('Content-Type', 'text/vtt')
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
        }

        // Production
        if (Storage::disk('vietnix')->exists($subtitleVtt)) {
            $content = Storage::disk('vietnix')->get($subtitleVtt);
            
            return response($content, 200)
                ->header('Content-Type', 'text/vtt')
                ->header('Access-Control-Allow-Origin', 'littlecat.vn')
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
        }

        abort(404, 'Subtitle content not found');
    }

    private function shouldProxyVideoForAppleMobile(Request $request): bool
    {
        $ua = (string) $request->userAgent();
        if ($ua === '') {
            return false;
        }

        return str_contains($ua, 'iPhone')
            || str_contains($ua, 'iPad')
            || str_contains($ua, 'iPod')
            || (str_contains($ua, 'Macintosh') && str_contains($ua, 'Mobile'));
    }

    private function streamMp4ForPreview(
        Request $request,
        string $diskName,
        string $filePath,
        string $downloadName
    ): StreamedResponse {
        if ($diskName === 'public') {
            return $this->streamLocalPublicMp4($request, $filePath, $downloadName);
        }

        return $this->streamRemoteMp4ViaHttp($request, $diskName, $filePath, $downloadName);
    }

    private function streamLocalPublicMp4(
        Request $request,
        string $filePath,
        string $downloadName
    ): StreamedResponse {
        $disk = Storage::disk('public');

        if (! $disk->exists($filePath)) {
            abort(404);
        }

        $absolutePath = $disk->path($filePath);
        $size = filesize($absolutePath);

        if ($size === false) {
            throw new HttpException(500, 'Không xác định được dung lượng video.');
        }

        [$start, $end, $status] = $this->resolveByteRange(
            $request->header('Range'),
            $size
        );

        $length = $end - $start + 1;

        $headers = [
            'Content-Type' => 'video/mp4',
            'Content-Disposition' => 'inline; filename="'.$downloadName.'"',
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, no-store',
            'Content-Length' => (string) $length,
        ];

        if ($status === 206) {
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
        }

        return response()->stream(function () use ($absolutePath, $start, $length) {
            $stream = fopen($absolutePath, 'rb');
            if ($stream === false) {
                throw new HttpException(500, 'Không mở được file video.');
            }

            try {
                fseek($stream, $start);
                $remaining = $length;

                while ($remaining > 0 && ! feof($stream)) {
                    $chunk = fread($stream, min(1024 * 1024, $remaining));
                    if ($chunk === false) {
                        break;
                    }

                    echo $chunk;
                    $remaining -= strlen($chunk);

                    if (ob_get_level() > 0) {
                        ob_flush();
                    }
                    flush();
                }
            } finally {
                fclose($stream);
            }
        }, $status, $headers);
    }

    private function streamRemoteMp4ViaHttp(
        Request $request,
        string $diskName,
        string $filePath,
        string $downloadName
    ): StreamedResponse {
        $disk = Storage::disk($diskName);
        $url = $disk->url($filePath);
        $range = trim((string) $request->header('Range'));
        $forwardHeaders = [];

        if ($range !== '') {
            $forwardHeaders['Range'] = $range;
        }

        $client = new Client([
            'timeout' => 900,
            'connect_timeout' => 45,
            'http_errors' => false,
        ]);

        $upstream = $client->get($url, [
            'stream' => true,
            'headers' => $forwardHeaders,
        ]);

        if (! in_array($upstream->getStatusCode(), [200, 206], true)) {
            throw new HttpException(
                502,
                'Không đọc được video từ storage (HTTP '.$upstream->getStatusCode().').'
            );
        }

        $headers = [
            'Content-Type' => $upstream->getHeaderLine('Content-Type') ?: 'video/mp4',
            'Content-Disposition' => 'inline; filename="'.$downloadName.'"',
            'Accept-Ranges' => $upstream->getHeaderLine('Accept-Ranges') ?: 'bytes',
            'Cache-Control' => 'private, no-store',
        ];

        foreach (['Content-Length', 'Content-Range'] as $header) {
            $value = $upstream->getHeaderLine($header);
            if ($value !== '') {
                $headers[$header] = $value;
            }
        }

        return response()->stream(function () use ($upstream) {
            $body = $upstream->getBody();

            while (! $body->eof()) {
                echo $body->read(512 * 1024);

                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();
            }
        }, $upstream->getStatusCode(), $headers);
    }

    /**
     * @return array{0:int,1:int,2:int}
     */
    private function resolveByteRange(?string $rangeHeader, int $size): array
    {
        $start = 0;
        $end = $size - 1;
        $status = 200;

        if ($size <= 0 || ! is_string($rangeHeader) || ! preg_match('/bytes=(\d*)-(\d*)/', $rangeHeader, $matches)) {
            return [$start, $end, $status];
        }

        $rangeStart = $matches[1];
        $rangeEnd = $matches[2];

        if ($rangeStart === '' && $rangeEnd === '') {
            return [$start, $end, $status];
        }

        if ($rangeStart === '') {
            $suffixLength = min((int) $rangeEnd, $size);
            $start = max(0, $size - $suffixLength);
        } else {
            $start = min((int) $rangeStart, $size - 1);
        }

        if ($rangeEnd !== '') {
            $end = min((int) $rangeEnd, $size - 1);
        }

        if ($end < $start) {
            $end = $size - 1;
        }

        return [$start, $end, 206];
    }
}
