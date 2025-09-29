<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminSubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::paginate(15);
        return Inertia::render('Admin/Subjects/Index', compact('subjects'));
    }

    public function create()
    {
        return Inertia::render('Admin/Subjects/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        Subject::create($validated);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Môn học đã được tạo thành công.');
    }

    public function show(Subject $subject)
    {
        return Inertia::render('Admin/Subjects/Show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return Inertia::render('Admin/Subjects/Edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        $subject->update($validated);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Môn học đã được cập nhật thành công.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Môn học đã được xóa thành công.');
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id'
        ]);

        Subject::whereIn('id', $validated['subject_ids'])->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Đã xóa ' . count($validated['subject_ids']) . ' môn học thành công.');
    }
}
