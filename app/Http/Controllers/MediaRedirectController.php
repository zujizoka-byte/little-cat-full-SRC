<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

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
}
