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
        if (!$video->file_path) {
            abort(404);
        }

        return redirect()->away(Storage::disk('vietnix')->url($video->file_path));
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
}
