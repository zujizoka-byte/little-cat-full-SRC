<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreBookController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', 'unique:books,slug'],
            'description'    => ['nullable', 'string'],
            'language'       => ['required', 'string', 'max:10'],
            'target_age_min' => ['nullable', 'integer', 'min:1', 'max:18'],
            'target_age_max' => ['nullable', 'integer', 'min:1', 'max:18'],
            'status'         => ['required', 'in:draft,published'],
        ]);

        // Auto-generate slug if empty
        if (empty($validated['slug'])) {
            $base = Str::slug($validated['title']);
            $slug = $base;
            $i    = 2;
            while (Book::where('slug', $slug)->exists()) {
                $slug = "{$base}-{$i}";
                $i++;
            }
            $validated['slug'] = $slug;
        }

        $book = Book::create($validated);

        return redirect()->route('admin.books.editor', $book->id)
            ->with('success', 'Đã tạo sách. Bắt đầu thêm trang!');
    }
}
