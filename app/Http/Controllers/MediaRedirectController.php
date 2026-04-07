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
     * - Local: đọc từ folder python (nhanh hơn fetch S3)
     * - Production: redirect trực tiếp sang S3
     */
    public function videoSubtitleVtt(Video $video)
    {
        $subtitleVtt = (string) ($video->getRawOriginal('subtitle_vtt') ?? '');
        if ($subtitleVtt === '') {
            abort(404);
        }

        // Local: đọc từ folder python hoặc storage
        if (app()->environment('local')) {
            // Nếu là URL ngoài → fetch nội dung
            if (str_starts_with($subtitleVtt, 'http://') || str_starts_with($subtitleVtt, 'https://')) {
                try {
                    $response = Http::get($subtitleVtt);

                    return response($response->body(), 200)
                        ->header('Content-Type', 'text/vtt')
                        ->header('Access-Control-Allow-Origin', '*')
                        ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                        ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
                } catch (\Throwable $e) {
                    abort(404, 'Subtitle URL not found: '.$e->getMessage());
                }
            }

            // Nếu bắt đầu bằng storage/ → đọc trực tiếp từ thư mục storage
            if (str_starts_with($subtitleVtt, 'storage/')) {
                $localPath = base_path($subtitleVtt);
                if (file_exists($localPath)) {
                    $content = file_get_contents($localPath);
                    return response($content, 200)
                        ->header('Content-Type', 'text/vtt')
                        ->header('Access-Control-Allow-Origin', '*')
                        ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                        ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
                }
            }

            // S3 key → lấy basename rồi đọc từ folder python cục bộ
            $filename = basename($subtitleVtt);
            $localPath = base_path('python/'.$filename);

            if (!file_exists($localPath)) {
                abort(404, 'Subtitle not found in python or storage folder: '.$subtitleVtt);
            }

            $content = file_get_contents($localPath);

            return response($content, 200)
                ->header('Content-Type', 'text/vtt')
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
        }

        // Production: đọc nội dung rồi trả về response VTT (không redirect)
        try {
            if (str_starts_with($subtitleVtt, 'http://') || str_starts_with($subtitleVtt, 'https://')) {
                $response = Http::get($subtitleVtt);

                if (! $response->successful()) {
                    abort(404, 'Subtitle URL not found');
                }

                $content = $response->body();
            } else {
                if (! Storage::disk('vietnix')->exists($subtitleVtt)) {
                    abort(404, 'Subtitle not found in storage');
                }

                $content = Storage::disk('vietnix')->get($subtitleVtt);
            }

            return response($content, 200)
                ->header('Content-Type', 'text/vtt')
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, X-Requested-With');
        } catch (\Throwable $e) {
            abort(404, 'Subtitle content not found: '.$e->getMessage());
        }
    }
}
