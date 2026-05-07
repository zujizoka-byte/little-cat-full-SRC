<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $segment = (string) $request->query('segment', 'all');
        $perPage = (int) $request->query('per_page', 12);
        $perPage = max(6, min($perPage, 48));

        $quizzesQuery = Quiz::query()
            ->where('is_active', true)
            ->where('type', '!=', 'littlefox')
            ->with([
                'topic',
                'subject',
                'lessons' => function ($query) {
                    $query->select(['id', 'quiz_id', 'course_id'])
                        ->with(['course' => function ($courseQuery) {
                            $courseQuery->select(['id', 'slug']);
                        }])
                        ->orderByRaw('(order_number = 0)')
                        ->orderBy('order_number')
                        ->orderBy('created_at')
                        ->limit(1);
                },
            ])
            ->orderBy('id', 'asc');

        if ($segment !== 'all') {
            $quizzesQuery->whereHas('subject', function ($query) use ($segment) {
                $query->where('slug', $segment);
            });
        }

        $quizzes = $quizzesQuery
            ->paginate($perPage)
            ->withQueryString();

        $segments = Subject::query()
            ->where('is_draft', false)
            ->whereHas('quizzes', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'slug'])
            ->map(function (Subject $subject) {
                return [
                    'label' => $subject->name,
                    'value' => $subject->slug,
                ];
            })
            ->prepend([
                'label' => 'Tất cả',
                'value' => 'all',
            ])
            ->values();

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
            'segments' => $segments,
            'currentSegment' => $segment,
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

