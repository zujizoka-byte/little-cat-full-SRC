<?php

namespace App\Http\Controllers\Admin\Media;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UploadController extends Controller
{
    /**
     * Upload image for editor — auto-converts to WebP
     */
    public function uploadImage(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $file         = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $isSvg        = in_array($file->getMimeType(), ['image/svg+xml', 'image/svg', 'text/plain'])
                            && strtolower($file->getClientOriginalExtension()) === 'svg';

            if ($isSvg) {
                // SVG: lưu thẳng, không convert
                $filename  = Str::uuid() . '.svg';
                $content   = file_get_contents($file->getRealPath());
                $mimeType  = 'image/svg+xml';
                $size      = strlen($content);
                Storage::disk('public')->put($filename, $content);
            } else {
                // Raster: convert sang WebP
                $filename = Str::uuid() . '.webp';
                $manager  = new ImageManager(new Driver());
                $content  = $manager->read($file->getRealPath())
                    ->toWebp(quality: 85)
                    ->toString();
                $mimeType = 'image/webp';
                $size     = strlen($content);
                Storage::disk('public')->put($filename, $content);
            }

            $media = Media::create([
                'path'          => $filename,
                'filename'      => $filename,
                'original_name' => $originalName,
                'mime_type'     => $mimeType,
                'size'          => $size,
                'disk'          => 'public',
            ]);

            return response()->json([
                'success'       => true,
                'id'            => $media->id,
                'url'           => $media->url,
                'path'          => $filename,
                'filename'      => $filename,
                'original_name' => $originalName,
                'size'          => $size,
                'mime_type'     => $mimeType,
            ]);

        } catch (\Exception $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi upload ảnh: ' . $e->getMessage(),
            ], 500);
        }
    }
}
