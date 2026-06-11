<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookPage;
use Illuminate\Http\JsonResponse;

class DeleteBookPageController extends Controller
{
    public function __invoke(Book $book, BookPage $page): JsonResponse
    {
        $page->delete();

        return response()->json(['success' => true]);
    }
}
