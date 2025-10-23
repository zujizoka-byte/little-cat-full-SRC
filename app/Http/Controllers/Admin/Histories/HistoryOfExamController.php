<?php

namespace App\Http\Controllers\Admin\Histories;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HistoryOfExamController extends Controller
{
    public function index(Request $request)
    {
        $query = QuizAttempt::with(['user', 'quiz', 'quiz.subject'])
            ->where('is_completed', true)
            ->orderBy('completed_at', 'desc');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('quiz', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->get('user_id'));
        }

        // Filter by quiz
        if ($request->filled('quiz_id')) {
            $query->where('quiz_id', $request->get('quiz_id'));
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('completed_at', '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('completed_at', '<=', $request->get('date_to'));
        }

        // Filter by score range
        if ($request->filled('min_score')) {
            $query->where('score', '>=', $request->get('min_score'));
        }

        if ($request->filled('max_score')) {
            $query->where('score', '<=', $request->get('max_score'));
        }

        $attempts = $query->paginate(20)->withQueryString();

        // Get data for filters
        $users = User::where('type', User::TYPE_MEMBER)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $quizzes = Quiz::where('is_active', true)
            ->orderBy('title')
            ->get(['id', 'title']);

        // Calculate statistics for each attempt
        $attempts->getCollection()->transform(function ($attempt) {
            $attempt->correct_answers = $attempt->score;
            $attempt->wrong_answers = $attempt->total_questions - $attempt->score;
            $attempt->percentage = $attempt->total_questions > 0
                ? round(($attempt->score / $attempt->total_questions) * 100, 2)
                : 0;
            return $attempt;
        });

        return Inertia::render('Admin/ExamResults/Index', [
            'attempts' => $attempts,
            'users' => $users,
            'quizzes' => $quizzes,
            'filters' => $request->only([
                'search', 'user_id', 'quiz_id', 'date_from', 'date_to', 'min_score', 'max_score'
            ])
        ]);
    }

    public function show(QuizAttempt $attempt)
    {
        $attempt->load(['user', 'quiz', 'quiz.subject', 'attemptAnswers.question', 'attemptAnswers.question.options']);

        // Calculate detailed statistics
        $attempt->correct_answers = $attempt->score;
        $attempt->wrong_answers = $attempt->total_questions - $attempt->score;
        $attempt->percentage = $attempt->total_questions > 0
            ? round(($attempt->score / $attempt->total_questions) * 100, 2)
            : 0;

        // Get time taken in minutes
        $attempt->time_taken_minutes = $attempt->time_taken ? round($attempt->time_taken / 60, 2) : 0;

        return Inertia::render('Admin/ExamResults/Show', [
            'attempt' => $attempt
        ]);
    }

    public function destroy(QuizAttempt $attempt)
    {
        $attempt->delete();

        // Redirect based on current route
        $redirectRoute = request()->routeIs('admin.quiz-attempts.*')
            ? 'admin.quiz-attempts.index'
            : 'admin.exam-results.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Lịch sử làm bài đã được xóa thành công.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'attempt_ids' => 'required|array',
            'attempt_ids.*' => 'exists:quiz_attempts,id'
        ]);

        QuizAttempt::whereIn('id', $request->attempt_ids)->delete();

        return redirect()->route('admin.exam-results.index')
            ->with('success', 'Đã xóa ' . count($request->attempt_ids) . ' lịch sử làm bài.');
    }

    public function export(Request $request)
    {
        // This method can be implemented later for exporting data
        return response()->json(['message' => 'Export functionality will be implemented']);
    }
}
