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

        return Inertia::render('Admin/QuizAttempts/Index', compact('attempts'));
    }

    public function show(QuizAttempt $quizAttempt)
    {
        $quizAttempt->load(['user', 'quiz', 'answers']);

        return Inertia::render('Admin/QuizAttempts/Show', [
            'attempt' => $quizAttempt
        ]);
    }

    public function destroy(QuizAttempt $quizAttempt)
    {
        $quizAttempt->delete();

        return redirect()->route('admin.quiz-attempts.index')
            ->with('success', 'Kết quả thi đã được xóa thành công.');
    }
}
