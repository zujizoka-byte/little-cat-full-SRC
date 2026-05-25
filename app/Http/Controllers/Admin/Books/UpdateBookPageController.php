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
            'type'       => ['sometimes', 'in:multi_line,single_line'],
            'letter'     => ['nullable', 'string', 'max:10'],
            'color'      => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $page->update($validated);

        return response()->json(['success' => true]);
    }
}
