<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLine;
use App\Models\BookPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UpdateBookLineController extends Controller
{
    public function __invoke(Request $request, Book $book, BookPage $page, BookLine $line): JsonResponse
    {
        $validated = $request->validate([
            'text'       => ['nullable', 'string', 'max:500'],
            'image_path' => ['nullable', 'string'],
            'image_type' => ['nullable', 'in:emoji,upload'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $line->update($validated);

        return response()->json(['success' => true]);
    }
}
