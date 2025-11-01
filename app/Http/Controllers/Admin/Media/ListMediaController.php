<?php

namespace App\Http\Controllers\Admin\Media;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;

class ListMediaController extends Controller
{
    /**
     * Get list of media files
     */
    public function index(Request $request)
    {
        $query = Media::query();

        // Filter by mime type (images only for now)
        if ($request->filled('mime_type')) {
            $query->where('mime_type', 'like', $request->get('mime_type') . '%');
        } else {
            // Default to images only
            $query->where('mime_type', 'like', 'image/%');
        }

        // Search by original name or filename
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('original_name', 'like', "%{$search}%")
                  ->orWhere('filename', 'like', "%{$search}%");
            });
        }

        // Filter by disk
        if ($request->filled('disk')) {
            $query->where('disk', $request->get('disk'));
        }

        // Order by latest first
        $query->orderBy('created_at', 'desc');

        // Get pagination or all
        $perPage = $request->get('per_page', 24);

        if ($perPage === 'all') {
            $media = $query->get();

            // Add URL to each media item
            $mediaData = $media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'url' => $item->url,
                    'path' => $item->path,
                    'filename' => $item->filename,
                    'original_name' => $item->original_name,
                    'mime_type' => $item->mime_type,
                    'size' => $item->size,
                    'disk' => $item->disk,
                    'created_at' => $item->created_at->toDateTimeString(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $mediaData,
            ]);
        }

        $media = $query->paginate((int) $perPage);

        // Add URL to each media item
        $mediaData = $media->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'url' => $item->url,
                'path' => $item->path,
                'filename' => $item->filename,
                'original_name' => $item->original_name,
                'mime_type' => $item->mime_type,
                'size' => $item->size,
                'disk' => $item->disk,
                'created_at' => $item->created_at->toDateTimeString(),
            ];
        });

        // Set the mapped collection back to paginator
        $media->setCollection($mediaData);

        return response()->json([
            'success' => true,
            'data' => $mediaData->values(),
            'pagination' => [
                'current_page' => $media->currentPage(),
                'last_page' => $media->lastPage(),
                'per_page' => $media->perPage(),
                'total' => $media->total(),
            ],
        ]);
    }
}

