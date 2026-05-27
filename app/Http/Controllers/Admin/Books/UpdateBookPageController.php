<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UpdateBookPageController extends Controller
{
    public function __invoke(Request $request, Book $book, BookPage $page): JsonResponse
    {
        $validated = $request->validate([
            'type'             => ['sometimes', 'in:multi_line,single_line,multi_line_one_image,multi_line_one_image_full'],
            'letter'           => ['nullable', 'string', 'max:10'],
            'color'            => ['nullable', 'string', 'max:10'],
            'sort_order'       => ['nullable', 'integer'],
            'page_image_path'  => ['sometimes', 'nullable', 'string'],
        ]);

        $page->update($validated);

        return response()->json(['success' => true]);
    }
}
