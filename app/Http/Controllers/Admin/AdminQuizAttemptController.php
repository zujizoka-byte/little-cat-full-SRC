<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminQuizAttemptController extends Controller
{
    public function index()
    {
        $attempts = QuizAttempt::with(['user', 'quiz'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Admin/ExamResults/Index', compact('attempts'));
    }

    public function show(QuizAttempt $quizAttempt)
    {
        $quizAttempt->load(['user', 'quiz', 'answers']);

        return Inertia::render('Admin/ExamResults/Show', [
            'attempt' => $quizAttempt
        ]);
    }

    public function destroy(QuizAttempt $quizAttempt)
    {
        $quizAttempt->delete();

        return redirect()->route('admin.exam-results.index')
            ->with('success', 'Lịch sử làm bài đã được xóa thành công.');
    }
}
