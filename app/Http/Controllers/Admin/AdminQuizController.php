<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminQuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::with('subject')->paginate(15);
        return Inertia::render('Admin/Quizzes/Index', compact('quizzes'));
    }

    public function create()
    {
        return Inertia::render('Admin/Quizzes/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'subject_id' => 'required|exists:subjects,id',
            'time_limit' => 'nullable|integer|min:1',
            'is_published' => 'boolean'
        ]);

        Quiz::create($validated);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Bài thi đã được tạo thành công.');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('subject');
        return Inertia::render('Admin/Quizzes/Show', compact('quiz'));
    }

    public function edit(Quiz $quiz)
    {
        $quiz->load('subject');
        return Inertia::render('Admin/Quizzes/Edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'subject_id' => 'required|exists:subjects,id',
            'time_limit' => 'nullable|integer|min:1',
            'is_published' => 'boolean'
        ]);

        $quiz->update($validated);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Bài thi đã được cập nhật thành công.');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Bài thi đã được xóa thành công.');
    }

    public function duplicate(Quiz $quiz)
    {
        $newQuiz = $quiz->replicate();
        $newQuiz->title = $quiz->title . ' (Bản sao)';
        $newQuiz->is_published = false;
        $newQuiz->save();

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Bài thi đã được sao chép thành công.');
    }

    public function publish(Quiz $quiz)
    {
        $quiz->update(['is_published' => true]);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Bài thi đã được xuất bản.');
    }

    public function unpublish(Quiz $quiz)
    {
        $quiz->update(['is_published' => false]);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Bài thi đã được ẩn.');
    }
}
