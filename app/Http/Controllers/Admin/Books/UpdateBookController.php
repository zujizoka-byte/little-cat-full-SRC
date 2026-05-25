<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UpdateBookController extends Controller
{
    public function __invoke(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', "unique:books,slug,{$book->id}"],
            'description'    => ['nullable', 'string'],
            'language'       => ['required', 'string', 'max:10'],
            'target_age_min' => ['nullable', 'integer', 'min:1', 'max:18'],
            'target_age_max' => ['nullable', 'integer', 'min:1', 'max:18'],
            'status'         => ['required', 'in:draft,published'],
        ]);

        $book->update($validated);

        return response()->json(['success' => true, 'book' => $book->fresh()]);
    }
}
