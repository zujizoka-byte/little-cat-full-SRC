<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ExamController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::where('is_active', true)
            ->with(['questions' => function ($query) {
                $query->inRandomOrder();
            }, 'topic', 'subject'])
            ->orderBy('id', 'desc')
            ->get();

        $reportData = null;
        if (Auth::check()) {
            $userId = Auth::id();

            $totalAttempts = QuizAttempt::where('user_id', $userId)->count();

            $completedQuizzes = QuizAttempt::where('user_id', $userId)
                ->where('is_completed', true)
                ->distinct('quiz_id')
                ->count('quiz_id');

            $completedAttempts = QuizAttempt::where('user_id', $userId)
                ->where('is_completed', true)
                ->get();

            $averageScore = 0;
            if ($completedAttempts->count() > 0) {
                $totalScore = $completedAttempts->sum('score');
                $averageScore = round($totalScore / $completedAttempts->count(), 2);
            }

            $currentRank = $this->calculateUserRank($userId);

            $reportData = [
                'totalAttempts' => $totalAttempts,
                'completedQuizzes' => $completedQuizzes,
                'averageScore' => $averageScore,
                'currentRank' => $currentRank,
            ];
        }

        return Inertia::render('Dashboard', [
            'auth' => [
                'user' => Auth::user() ? [
                    'id' => Auth::user()->id,
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ] : null,
            ],
            'quizzes' => $quizzes,
            'reportData' => $reportData,
        ]);
    }

    private function calculateUserRank($userId)
    {
        $userCompletedAttempts = QuizAttempt::where('user_id', $userId)
            ->where('is_completed', true)
            ->count();

        if ($userCompletedAttempts == 0) {
            return 'không xác định';
        }

        $userScores = QuizAttempt::where('is_completed', true)
            ->selectRaw('user_id, AVG(score) as avg_score')
            ->groupBy('user_id')
            ->orderBy('avg_score', 'desc')
            ->get();

        $rank = 1;
        foreach ($userScores as $userScore) {
            if ($userScore->user_id == $userId) {
                return $rank;
            }
            $rank++;
        }

        return $userScores->count() + 1;
    }
}

