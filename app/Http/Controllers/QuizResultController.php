<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\UserAnswer;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuizResultController extends Controller
{
    public function index(Request $request)
    {
        $attempts = QuizAttempt::where('user_id', auth()->id())
            ->where('is_completed', true)
            ->with(['quiz.subject', 'quiz.topic', 'userAnswers.question' => function($query) {
                $query->with(['options' => function($optionsQuery) {
                    // Only load options for questions that have them (not matched_group)
                    $optionsQuery->whereHas('question', function($q) {
                        $q->where('question_type', '!=', 'matched_group');
                    });
                }]);
            }])
            ->orderBy('completed_at', 'desc')
            ->get();


        return Inertia::render('Quiz/Results/Index', [
            'attempts' => $attempts,
            'auth' => [
                'user' => auth()->user()
            ]
        ]);
    }

    public function show(QuizAttempt $attempt)
    {
        // Ensure user can only view their own attempts
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        // Only show completed attempts
        if (!$attempt->is_completed) {
            abort(404, 'Quiz attempt not completed yet');
        }

        $attempt->load(['quiz.subject', 'quiz.topic', 'userAnswers.question' => function($query) {
            $query->with(['options' => function($optionsQuery) {
                // Only load options for questions that have them (not matched_group)
                $optionsQuery->whereHas('question', function($q) {
                    $q->where('question_type', '!=', 'matched_group');
                });
            }]);
        }]);

        return Inertia::render('Quiz/Results/Show', [
            'attempt' => $attempt,
        ]);
    }

    public function statistics(Request $request)
    {
        $userId = auth()->id();

        // Overall statistics
        $totalAttempts = QuizAttempt::where('user_id', $userId)->count();
        $completedAttempts = QuizAttempt::where('user_id', $userId)
            ->where('is_completed', true)
            ->count();
        $totalScore = QuizAttempt::where('user_id', $userId)
            ->where('is_completed', true)
            ->sum('score');
        $averageScore = $completedAttempts > 0 ? round($totalScore / $completedAttempts, 2) : 0;

        // Recent attempts (last 10)
        $recentAttempts = QuizAttempt::where('user_id', $userId)
            ->with('quiz')
            ->orderBy('completed_at', 'desc')
            ->limit(10)
            ->get();

        // Performance by question type
        $questionTypeStats = UserAnswer::whereHas('attempt', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with('question')
            ->get()
            ->groupBy('question.question_type')
            ->map(function ($answers) {
                $total = $answers->count();
                $correct = $answers->where('is_correct', true)->count();
                return [
                    'total' => $total,
                    'correct' => $correct,
                    'accuracy' => $total > 0 ? round(($correct / $total) * 100, 1) : 0,
                ];
            });

        // Weekly progress
        $weeklyProgress = QuizAttempt::where('user_id', $userId)
            ->where('is_completed', true)
            ->selectRaw('quiz_id, AVG(score) as avg_score, COUNT(*) as attempts')
            ->with('quiz')
            ->groupBy('quiz_id')
            ->orderBy('quiz_id')
            ->get();

        return Inertia::render('Quiz/Results/Statistics', [
            'overall' => [
                'total_attempts' => $totalAttempts,
                'completed_attempts' => $completedAttempts,
                'total_score' => $totalScore,
                'average_score' => $averageScore,
                'completion_rate' => $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100, 1) : 0,
            ],
            'recent_attempts' => $recentAttempts,
            'question_type_stats' => $questionTypeStats,
            'weekly_progress' => $weeklyProgress,
        ]);
    }

    public function detailedResults(QuizAttempt $attempt)
    {
        // Ensure user can only view their own attempts
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        $attempt->load(['quiz', 'userAnswers.question' => function($query) {
            $query->with(['options' => function($optionsQuery) {
                // Only load options for questions that have them (not matched_group)
                $optionsQuery->whereHas('question', function($q) {
                    $q->where('question_type', '!=', 'matched_group');
                });
            }]);
        }]);

        // Group answers by question type for better analysis
        $answersByType = $attempt->userAnswers->groupBy('question.question_type');

        return Inertia::render('Quiz/Results/Detailed', [
            'attempt' => $attempt,
            'answers_by_type' => $answersByType,
        ]);
    }
}
