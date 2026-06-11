<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookLine;
use App\Models\BookPage;
use Inertia\Inertia;
use Inertia\Response;

class BookController extends Controller
{
    public function index() 
    {
        $books = Book::where('status', 'published')
            ->get(['id', 'title', 'slug', 'description', 'cover_image_path', 'target_age_min', 'target_age_max', 'language'])
            ->map(fn (Book $book) => [
                'id'               => $book->id,
                'title'            => $book->title,
                'slug'             => $book->slug,
                'description'      => $book->description,
                'cover_image_path' => $book->cover_image_path,
                'cover_image_url'  => $book->cover_image_url,
                'target_age_min'   => $book->target_age_min,
                'target_age_max'   => $book->target_age_max,
                'language'         => $book->language,
            ]);

        return Inertia::render('Books/Index', [
            'books' => $books,
        ]);
    }

    public function reading(string $slug): Response
    {
        $query = Book::with(['pages.lines'])->where('slug', $slug);

        if (!request()->boolean('preview')) {
            $query->where('status', 'published');
        }

        $book = $query->firstOrFail();

        $data = [
            'id'    => $book->id,
            'title' => $book->title,
            'slug'  => $book->slug,
            'pages' => $book->pages->map(fn(BookPage $page) => [
                'id'              => $page->id,
                'type'            => $page->type,
                'letter'          => $page->letter,
                'color'           => $page->color,
                'page_image_url'  => $page->page_image_url,
                'lines'  => $page->lines->map(fn(BookLine $line) => [
                    'id'          => $line->id,
                    'text'        => $line->text,
                    'image_path'  => $line->image_path,
                    'image_type'  => $line->image_type,
                    'image_url'   => $line->image_url,
                    'audio_url'   => $line->audio_url,
                    'speechmarks' => $line->speechmarks ?? [],
                ])->values(),
            ])->values(),
        ];

        return Inertia::render('Books/Reading', [
            'book' => $data,
        ]);
    }

    public function print(string $slug): Response
    {
        $query = Book::with(['pages.lines'])->where('slug', $slug);

        if (!request()->boolean('preview')) {
            $query->where('status', 'published');
        }

        $book = $query->firstOrFail();

        $data = [
            'id'    => $book->id,
            'title' => $book->title,
            'slug'  => $book->slug,
            'pages' => $book->pages->map(fn(BookPage $page) => [
                'id'     => $page->id,
                'type'   => $page->type,
                'letter' => $page->letter,
                'color'  => $page->color,
                'lines'  => $page->lines->map(fn(BookLine $line) => [
                    'id'          => $line->id,
                    'text'        => $line->text,
                    'image_path'  => $line->image_path,
                    'image_type'  => $line->image_type,
                    'image_url'   => $line->image_url,
                ])->values(),
            ])->values(),
        ];

        return Inertia::render('Books/Print', [
            'book' => $data,
        ]);
    }

    public function listening(string $slug): Response
    {
        $query = Book::with(['pages.lines'])->where('slug', $slug);

        if (!request()->boolean('preview')) {
            $query->where('status', 'published');
        }

        $book = $query->firstOrFail();

        $data = [
            'id'    => $book->id,
            'title' => $book->title,
            'slug'  => $book->slug,
            'pages' => $book->pages->map(fn(BookPage $page) => [
                'id'              => $page->id,
                'type'            => $page->type,
                'letter'          => $page->letter,
                'color'           => $page->color,
                'page_image_url'  => $page->page_image_url,
                'lines'  => $page->lines->map(fn(BookLine $line) => [
                    'id'          => $line->id,
                    'text'        => $line->text,
                    'image_path'  => $line->image_path,
                    'image_type'  => $line->image_type,
                    'image_url'   => $line->image_url,
                    'audio_url'   => $line->audio_url,
                    'speechmarks' => $line->speechmarks ?? [],
                ])->values(),
            ])->values(),
        ];

        return Inertia::render('Books/Listening', [
            'book' => $data,
        ]);
    }

    private function getFakeBook(string $slug): array
    {
        return [
            'title' => 'My ABC Book',
            'slug'  => $slug,
            'pages' => [

                // 0 ── Aa ─────────────────────────────────────────────────
                ['id' => 0, 'type' => 'content', 'letter' => 'Aa', 'color' => '#e53e3e',
                    'lines' => [
                        ['text' => 'This is an apple.', 'emoji' => '🍎'],
                        ['text' => 'This is an ant.', 'emoji' => '🐜'],
                        ['text' => 'This is an alligator.', 'emoji' => '🐊'],
                        ['text' => 'This is an ax.', 'emoji' => '🪓'],
                        ['text' => 'This is an astronaut.', 'emoji' => '👨‍🚀'],
                        ['text' => 'This is an acorn.', 'emoji' => '🌰'],
                        ['text' => 'This is an airplane.', 'emoji' => '✈️'],
                    ]],

                // 1 ── Bb ─────────────────────────────────────────────────
                ['id' => 1, 'type' => 'content', 'letter' => 'Bb', 'color' => '#d97706',
                    'lines' => [
                        ['text' => 'This is a bear.', 'emoji' => '🐻'],
                        ['text' => 'This is a ball.', 'emoji' => '⚽'],
                        ['text' => 'This is a banana.', 'emoji' => '🍌'],
                        ['text' => 'This is a boat.', 'emoji' => '⛵'],
                        ['text' => 'This is a bird.', 'emoji' => '🐦'],
                        ['text' => 'This is a bee.', 'emoji' => '🐝'],
                        ['text' => 'This is a butterfly.', 'emoji' => '🦋'],
                    ]],

                // 2 ── Cc ─────────────────────────────────────────────────
                ['id' => 2, 'type' => 'content', 'letter' => 'Cc', 'color' => '#7c3aed',
                    'lines' => [
                        ['text' => 'This is a cat.', 'emoji' => '🐱'],
                        ['text' => 'This is a car.', 'emoji' => '🚗'],
                        ['text' => 'This is a cake.', 'emoji' => '🎂'],
                        ['text' => 'This is a cow.', 'emoji' => '🐄'],
                        ['text' => 'This is a cookie.', 'emoji' => '🍪'],
                        ['text' => 'This is a cloud.', 'emoji' => '☁️'],
                        ['text' => 'This is a crown.', 'emoji' => '👑'],
                    ]],

                // 3 ── Dd ─────────────────────────────────────────────────
                ['id' => 3, 'type' => 'content', 'letter' => 'Dd', 'color' => '#2563eb',
                    'lines' => [
                        ['text' => 'This is a dog.', 'emoji' => '🐶'],
                        ['text' => 'This is a duck.', 'emoji' => '🦆'],
                        ['text' => 'This is a dinosaur.', 'emoji' => '🦕'],
                        ['text' => 'This is a dolphin.', 'emoji' => '🐬'],
                        ['text' => 'This is a drum.', 'emoji' => '🥁'],
                        ['text' => 'This is a diamond.', 'emoji' => '💎'],
                        ['text' => 'This is a donut.', 'emoji' => '🍩'],
                    ]],

                // 4 ── Ee ─────────────────────────────────────────────────
                ['id' => 4, 'type' => 'content', 'letter' => 'Ee', 'color' => '#059669',
                    'lines' => [
                        ['text' => 'This is an elephant.', 'emoji' => '🐘'],
                        ['text' => 'This is an egg.', 'emoji' => '🥚'],
                        ['text' => 'This is an eagle.', 'emoji' => '🦅'],
                        ['text' => 'This is an earth.', 'emoji' => '🌍'],
                        ['text' => 'This is an elf.', 'emoji' => '🧝'],
                        ['text' => 'This is an envelope.', 'emoji' => '✉️'],
                        ['text' => 'This is an eggplant.', 'emoji' => '🍆'],
                    ]],

                // 5 ── Ff ─────────────────────────────────────────────────
                ['id' => 5, 'type' => 'content', 'letter' => 'Ff', 'color' => '#0891b2',
                    'lines' => [
                        ['text' => 'This is a fish.', 'emoji' => '🐟'],
                        ['text' => 'This is a flower.', 'emoji' => '🌸'],
                        ['text' => 'This is a frog.', 'emoji' => '🐸'],
                        ['text' => 'This is a fire.', 'emoji' => '🔥'],
                        ['text' => 'This is a flag.', 'emoji' => '🚩'],
                        ['text' => 'This is a fox.', 'emoji' => '🦊'],
                        ['text' => 'This is a fork.', 'emoji' => '🍴'],
                    ]],

                // 6 ── Gg ─────────────────────────────────────────────────
                ['id' => 6, 'type' => 'content', 'letter' => 'Gg', 'color' => '#16a34a',
                    'lines' => [
                        ['text' => 'This is a goat.', 'emoji' => '🐐'],
                        ['text' => 'This is a grape.', 'emoji' => '🍇'],
                        ['text' => 'This is a guitar.', 'emoji' => '🎸'],
                        ['text' => 'This is a ghost.', 'emoji' => '👻'],
                        ['text' => 'This is a gift.', 'emoji' => '🎁'],
                        ['text' => 'This is a giraffe.', 'emoji' => '🦒'],
                        ['text' => 'This is a globe.', 'emoji' => '🌐'],
                    ]],
            ],
        ];
    }
}
