<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaRedirectController extends Controller
{
    /**
     * Redirect tới URL object trên Vietnix / public disk (ảnh khóa học).
     */
    public function courseImage(Course $course): Response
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
     * Stream video qua Laravel (CORS + Range) thay vì redirect sang S3.
     */
    public function video(Request $request, Video $video): Response
    {
        if (!$video->file_path) {
            abort(404);
        }

        if ($request->isMethod('OPTIONS')) {
            return $this->corsVideoResponse(response('', 204), $request);
        }

        if (app()->environment('local') && Storage::disk('public')->exists($video->file_path)) {
            return $this->streamLocalFile(
                Storage::disk('public')->path($video->file_path),
                'video/mp4',
                $request
            );
        }

        return $this->streamVietnixFile($video->file_path, $request);
    }

    /**
     * Stream voice acting video qua Laravel (CORS + Range).
     */
    public function voiceActingVideo(Request $request, Video $video): Response
    {
        $voicePath = (string) ($video->voice_acting_file ?? '');

        if (empty($voicePath)) {
            abort(404);
        }

        if ($request->isMethod('OPTIONS')) {
            return $this->corsVideoResponse(response('', 204), $request);
        }

        if (app()->environment('local') && Storage::disk('public')->exists($voicePath)) {
            return $this->streamLocalFile(
                Storage::disk('public')->path($voicePath),
                'video/mp4',
                $request
            );
        }

        return $this->streamVietnixFile($voicePath, $request);
    }

    public function videoSubtitleVtt(Request $request, Video $video): Response
    {
        $subtitleVtt = (string) ($video->getRawOriginal('subtitle_vtt') ?? '');

        if (empty($subtitleVtt)) {
            abort(404);
        }

        $corsOrigin = $this->corsOrigin($request);

        // Local
        if (app()->environment('local') && Storage::disk('public')->exists($subtitleVtt)) {
            $content = Storage::disk('public')->get($subtitleVtt);

            return response($content, 200)
                ->header('Content-Type', 'text/vtt')
                ->header('Access-Control-Allow-Origin', $corsOrigin)
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
        }

        // Production
        if (Storage::disk('vietnix')->exists($subtitleVtt)) {
            $content = Storage::disk('vietnix')->get($subtitleVtt);

            return response($content, 200)
                ->header('Content-Type', 'text/vtt')
                ->header('Access-Control-Allow-Origin', $corsOrigin)
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
        }

        abort(404, 'Subtitle content not found');
    }

    private function streamLocalFile(string $absolutePath, string $defaultMime, Request $request): BinaryFileResponse
    {
        if (!is_file($absolutePath)) {
            abort(404);
        }

        $mime = mime_content_type($absolutePath) ?: $defaultMime;

        $response = response()->file($absolutePath, [
            'Content-Type' => $mime,
            'Accept-Ranges' => 'bytes',
        ]);

        return $this->corsVideoResponse($response, $request);
    }

    private function streamVietnixFile(string $path, Request $request): Response
    {
        $disk = Storage::disk('vietnix');

        if (!$disk->exists($path)) {
            abort(404);
        }

        $size = (int) $disk->size($path);
        $mime = $disk->mimeType($path) ?: 'video/mp4';

        if ($request->isMethod('HEAD')) {
            return $this->corsVideoResponse(response('', 200, [
                'Content-Type' => $mime,
                'Content-Length' => (string) $size,
                'Accept-Ranges' => 'bytes',
            ]), $request);
        }

        [$status, $start, $end, $length] = $this->parseByteRange($request->header('Range'), $size);

        $params = [
            'Bucket' => config('filesystems.disks.vietnix.bucket'),
            'Key' => $path,
        ];

        if ($status === 206) {
            $params['Range'] = "bytes={$start}-{$end}";
        }

        $result = $disk->getClient()->getObject($params);

        $headers = [
            'Content-Type' => $mime,
            'Accept-Ranges' => 'bytes',
            'Content-Length' => (string) $length,
        ];

        if ($status === 206) {
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
        }

        $response = new StreamedResponse(function () use ($result) {
            $body = $result['Body'];
            while (!$body->eof()) {
                echo $body->read(8192);
            }
        }, $status, $headers);

        return $this->corsVideoResponse($response, $request);
    }

    /**
     * @return array{0: int, 1: int, 2: int, 3: int}
     */
    private function parseByteRange(?string $rangeHeader, int $size): array
    {
        if ($size === 0) {
            return [200, 0, 0, 0];
        }

        if ($rangeHeader === null || !preg_match('/bytes=(\d*)-(\d*)/', $rangeHeader, $matches)) {
            return [200, 0, $size - 1, $size];
        }

        $start = $matches[1] !== '' ? (int) $matches[1] : null;
        $end = $matches[2] !== '' ? (int) $matches[2] : null;

        if ($start === null && $end !== null) {
            $start = max(0, $size - $end);
            $end = $size - 1;
        } elseif ($start !== null && $end === null) {
            $end = $size - 1;
        } elseif ($start === null) {
            return [200, 0, $size - 1, $size];
        }

        $start = max(0, min($start, $size - 1));
        $end = max($start, min($end, $size - 1));
        $length = $end - $start + 1;

        return [206, $start, $end, $length];
    }

    private function corsVideoResponse(Response $response, Request $request): Response
    {
        $origin = $this->corsOrigin($request);

        $response->headers->set('Access-Control-Allow-Origin', $origin);
        $response->headers->set('Access-Control-Allow-Methods', 'GET, HEAD, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Range, Content-Type');
        $response->headers->set('Access-Control-Expose-Headers', 'Content-Length, Content-Range, Accept-Ranges');

        if ($origin !== '*') {
            $response->headers->set('Vary', 'Origin');
        }

        return $response;
    }

    private function corsOrigin(?Request $request): string
    {
        if (app()->environment('local')) {
            return '*';
        }

        $origin = $request?->header('Origin');
        $allowed = [
            'https://littlecat.vn',
            'http://littlecat.vn',
        ];

        if ($origin && in_array($origin, $allowed, true)) {
            return $origin;
        }

        return 'https://littlecat.vn';
    }
}
