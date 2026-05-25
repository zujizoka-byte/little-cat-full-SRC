<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoreBookLineController extends Controller
{
    public function __invoke(Request $request, Book $book, BookPage $page): JsonResponse
    {
        $validated = $request->validate([
            'text'       => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['text']       ??= '';
        $validated['sort_order'] ??= ($page->lines()->max('sort_order') ?? -1) + 1;

        $line = $page->lines()->create($validated);

        return response()->json([
            'success' => true,
            'line'    => [
                'id'              => $line->id,
                'sort_order'      => $line->sort_order,
                'text'            => $line->text,
                'image_path'      => null,
                'image_url'       => null,
                'audio_path'      => null,
                'audio_url'       => null,
                'has_speechmarks' => false,
            ],
        ], 201);
    }
}
