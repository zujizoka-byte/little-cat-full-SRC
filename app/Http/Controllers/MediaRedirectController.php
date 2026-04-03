<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class MediaRedirectController extends Controller
{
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
        if (! $video->file_path) {
            abort(404);
        }

        return redirect()->away(Storage::disk('vietnix')->url($video->file_path));
    }

    /**
     * Trả về subtitle VTT file.
     * - Local: fetch S3 file rồi serve với CORS header để tránh mixed content
     * - Production: redirect trực tiếp sang S3
     */
    public function videoSubtitleVtt(Video $video)
    {
        $subtitleVtt = (string) ($video->getRawOriginal('subtitle_vtt') ?? '');
        if ($subtitleVtt === '') {
            abort(404);
        }

        // Local: fetch file từ S3 rồi serve với CORS
        if (app()->environment('local')) {
            // Nếu là URL ngoài → fetch nội dung
            if (str_starts_with($subtitleVtt, 'http://') || str_starts_with($subtitleVtt, 'https://')) {
                $url = $subtitleVtt;
            } else {
                // Lấy URL S3 từ S3 key
                $url = Storage::disk('vietnix')->url($subtitleVtt);
            }

            try {
                $response = Http::get($url);

                return response($response->body(), 200)
                    ->header('Content-Type', 'text/vtt; charset=utf-8')
                    ->header('Access-Control-Allow-Origin', '*');
            } catch (\Throwable $e) {
                abort(404, 'Subtitle file not found: '.$e->getMessage());
            }
        }

        // Production: redirect trực tiếp sang S3
        if (str_starts_with($subtitleVtt, 'http://') || str_starts_with($subtitleVtt, 'https://')) {
            return redirect()->away($subtitleVtt);
        }

        return redirect()->away(Storage::disk('vietnix')->url($subtitleVtt));
    }
}
