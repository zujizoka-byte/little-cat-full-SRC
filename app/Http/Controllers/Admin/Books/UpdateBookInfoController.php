<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UpdateBookInfoController extends Controller
{
    public function __invoke(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', "unique:books,slug,{$book->id}"],
            'description'    => ['nullable', 'string'],
            'target_age_min' => ['nullable', 'integer', 'min:1', 'max:18'],
            'target_age_max' => ['nullable', 'integer', 'min:1', 'max:18'],
            'status'         => ['required', 'in:draft,published'],
            'cover_image'    => ['nullable', 'image', 'max:5120'],
        ]);

        $data = [
            'title'          => $validated['title'],
            'slug'           => $validated['slug'] ?: $book->slug,
            'description'    => $validated['description'] ?? null,
            'target_age_min' => $validated['target_age_min'] ?? null,
            'target_age_max' => $validated['target_age_max'] ?? null,
            'status'         => $validated['status'],
        ];

        if ($request->hasFile('cover_image')) {
            $file     = $request->file('cover_image');
            $filename = 'books/covers/' . $book->id . '_' . time() . '.webp';

            $manager  = new ImageManager(new Driver());
            $webp     = $manager->read($file->getRealPath())
                ->toWebp(quality: 85)
                ->toString();

            Storage::disk('vietnix')->put($filename, $webp, 'public');

            $data['cover_image_path'] = Storage::disk('vietnix')->url($filename);
        }

        $book->update($data);

        return redirect()->route('admin.books.edit', $book->id)
            ->with('success', 'Đã lưu thông tin sách.');
    }
}
