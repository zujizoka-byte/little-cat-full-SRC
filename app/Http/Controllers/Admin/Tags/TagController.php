<?php

namespace App\Http\Controllers\Admin\Tags;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Tag::query()->withCount('courses');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $tags = $query->orderByDesc('updated_at')->paginate(15)->withQueryString();

        return Inertia::render('Admin/Tags/ListTag', [
            'tags' => $tags,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Tags/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
            'slug' => 'nullable|string|max:255|unique:tags,slug',
        ]);

        if (blank($validated['slug'] ?? null)) {
            $validated['slug'] = UniqueSlug::fromName($validated['name'], new Tag);
        }

        Tag::create($validated);

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tag đã được tạo thành công.');
    }

    public function edit(Tag $tag): Response
    {
        return Inertia::render('Admin/Tags/Edit', [
            'tag' => $tag,
        ]);
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,'.$tag->id,
            'slug' => 'nullable|string|max:255|unique:tags,slug,'.$tag->id,
        ]);

        if (blank($validated['slug'] ?? null)) {
            $validated['slug'] = UniqueSlug::fromName($validated['name'], new Tag, $tag->id);
        }

        $tag->update($validated);

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tag đã được cập nhật thành công.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        if ($tag->courses()->exists()) {
            return redirect()->route('admin.tags.index')
                ->with('error', 'Không thể xóa tag đang được gắn với khóa học Stories.');
        }

        $tag->delete();

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tag đã được xóa thành công.');
    }

    public function bulkDelete(Request $request): RedirectResponse
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:tags,id',
        ]);

        $tags = Tag::query()
            ->whereIn('id', $request->input('ids'))
            ->withCount('courses')
            ->get();

        $blocked = $tags->where('courses_count', '>', 0);
        if ($blocked->isNotEmpty()) {
            return redirect()->route('admin.tags.index')
                ->with('error', 'Một số tag đang được gắn với khóa học, không thể xóa.');
        }

        $deletedCount = Tag::whereIn('id', $request->input('ids'))->delete();

        return redirect()->route('admin.tags.index')
            ->with('success', "Đã xóa {$deletedCount} tag thành công.");
    }
}
