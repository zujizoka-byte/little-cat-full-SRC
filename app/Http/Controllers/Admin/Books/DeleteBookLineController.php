<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLine;
use App\Models\BookPage;
use Illuminate\Http\JsonResponse;

class DeleteBookLineController extends Controller
{
    public function __invoke(Book $book, BookPage $page, BookLine $line): JsonResponse
    {
        $line->delete();

        return response()->json(['success' => true]);
    }
}
