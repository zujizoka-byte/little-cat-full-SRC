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
            $filename     = Str::uuid() . '.webp';

            // Convert to WebP
            $manager = new ImageManager(new Driver());
            $webp    = $manager->read($file->getRealPath())
                ->toWebp(quality: 85)
                ->toString();

            Storage::disk('public')->put($filename, $webp);

            $media = Media::create([
                'path'          => $filename,
                'filename'      => $filename,
                'original_name' => $originalName,
                'mime_type'     => 'image/webp',
                'size'          => strlen($webp),
                'disk'          => 'public',
            ]);

            return response()->json([
                'success'       => true,
                'id'            => $media->id,
                'url'           => $media->url,
                'path'          => $filename,
                'filename'      => $filename,
                'original_name' => $originalName,
                'size'          => strlen($webp),
                'mime_type'     => 'image/webp',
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
