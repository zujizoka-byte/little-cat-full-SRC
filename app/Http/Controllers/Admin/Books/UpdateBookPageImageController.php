<?php
namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class UpdateBookPageImageController extends Controller
{
    public function __invoke(Request $request, Book $book, BookPage $page): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'max:5120', 'mimes:jpeg,png,jpg,gif,webp,svg'],
        ]);

        $file  = $request->file('image');
        $isSvg = in_array($file->getMimeType(), ['image/svg+xml', 'image/svg', 'text/plain'])
                 && strtolower($file->getClientOriginalExtension()) === 'svg';

        if ($isSvg) {
            // SVG: lưu thẳng, không convert
            $filename = Str::uuid() . '.svg';
            $path     = "book-pages/{$filename}";
            Storage::disk('vietnix')->put($path, file_get_contents($file->getRealPath()));
        } else {
            // Raster: convert sang WebP
            $manager  = new ImageManager(new Driver());
            $webp     = $manager->read($file->getRealPath())->toWebp(quality: 85)->toString();
            $filename = Str::uuid() . '.webp';
            $path     = "book-pages/{$filename}";
            Storage::disk('vietnix')->put($path, $webp);
        }

        $url = Storage::disk('vietnix')->url($path);
        $page->update(['page_image_path' => $url]);

        return response()->json(['success' => true, 'page_image_url' => $url]);
    }
}
