<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Inertia\Inertia;
use Inertia\Response;

class EditBookController extends Controller
{
    public function __invoke(Book $book): Response
    {
        return Inertia::render('Admin/Books/EditBook', [
            'book' => [
                'id'              => $book->id,
                'title'           => $book->title,
                'slug'            => $book->slug,
                'description'     => $book->description,
                'cover_image_url' => $book->cover_image_url,
                'language'        => $book->language,
                'target_age_min'  => $book->target_age_min,
                'target_age_max'  => $book->target_age_max,
                'status'          => $book->status,
            ],
        ]);
    }
}
