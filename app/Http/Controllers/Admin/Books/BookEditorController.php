<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Inertia\Inertia;
use Inertia\Response;

class BookEditorController extends Controller
{
    public function __invoke(Book $book): Response
    {
        $book->load(['pages' => function ($q) {
            $q->orderBy('sort_order')->with(['lines' => function ($q) {
                $q->orderBy('sort_order');
            }]);
        }]);

        $pages = $book->pages->map(fn ($page) => [
            'id'              => $page->id,
            'sort_order'      => $page->sort_order,
            'type'            => $page->type,
            'letter'          => $page->letter,
            'color'           => $page->color,
            'page_image_url'  => $page->page_image_url,
            'page_image_path' => $page->page_image_path,
            'lines'           => $page->lines->map(fn ($line) => [
                'id'              => $line->id,
                'sort_order'      => $line->sort_order,
                'text'            => $line->text,
                'image_path'      => $line->image_path,
                'image_type'      => $line->image_type,
                'image_url'       => $line->image_url,
                'audio_path'      => $line->audio_path,
                'audio_url'       => $line->audio_url,
                'has_speechmarks' => ! empty($line->speechmarks),
            ])->values(),
        ])->values();

        return Inertia::render('Admin/Books/Editor', [
            'book'  => [
                'id'             => $book->id,
                'title'          => $book->title,
                'slug'           => $book->slug,
                'description'    => $book->description,
                'language'       => $book->language,
                'target_age_min' => $book->target_age_min,
                'target_age_max' => $book->target_age_max,
                'status'         => $book->status,
            ],
            'pages' => $pages,
        ]);
    }
}
