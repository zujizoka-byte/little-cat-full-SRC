<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoreBookPageController extends Controller
{
    public function __invoke(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'type'       => ['required', 'in:multi_line,single_line,multi_line_one_image'],
            'letter'     => ['nullable', 'string', 'max:10'],
            'color'      => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['sort_order'] ??= ($book->pages()->max('sort_order') ?? -1) + 1;

        $page = $book->pages()->create($validated);

        return response()->json([
            'success' => true,
            'page'    => [
                'id'         => $page->id,
                'sort_order' => $page->sort_order,
                'type'       => $page->type,
                'letter'     => $page->letter,
                'color'      => $page->color,
                'page_image_url' => null,
                'lines'      => [],
            ],
        ], 201);
    }
}
