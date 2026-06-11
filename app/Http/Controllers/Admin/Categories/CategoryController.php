<?php

namespace App\Http\Controllers\Admin\Categories;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Category::query()->withCount('courses');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        $categories = $query->orderByDesc('updated_at')->paginate(15)->withQueryString();

        return Inertia::render('Admin/Categories/ListCategory', [
            'categories' => $categories,
            'filters' => $request->only(['search', 'type']),
            'typeOptions' => ['story'],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Categories/Create', [
            'typeOptions' => ['story'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'type' => 'required|string|max:50|in:story',
        ]);

        if (blank($validated['slug'] ?? null)) {
            $validated['slug'] = UniqueSlug::fromName($validated['name'], new Category);
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category đã được tạo thành công.');
    }

    public function edit(Category $category): Response
    {
        return Inertia::render('Admin/Categories/Edit', [
            'category' => $category,
            'typeOptions' => ['story'],
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
            'slug' => 'nullable|string|max:255|unique:categories,slug,'.$category->id,
            'type' => 'required|string|max:50|in:story',
        ]);

        if (blank($validated['slug'] ?? null)) {
            $validated['slug'] = UniqueSlug::fromName($validated['name'], new Category, (string) $category->id);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category đã được cập nhật thành công.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->courses()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Không thể xóa category đang được gắn với khóa học Stories.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category đã được xóa thành công.');
    }

    public function bulkDelete(Request $request): RedirectResponse
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:categories,id',
        ]);

        $categories = Category::query()
            ->whereIn('id', $request->input('ids'))
            ->withCount('courses')
            ->get();

        $blocked = $categories->where('courses_count', '>', 0);
        if ($blocked->isNotEmpty()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Một số category đang được gắn với khóa học, không thể xóa.');
        }

        $deletedCount = Category::whereIn('id', $request->input('ids'))->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã xóa {$deletedCount} category thành công.");
    }
}
