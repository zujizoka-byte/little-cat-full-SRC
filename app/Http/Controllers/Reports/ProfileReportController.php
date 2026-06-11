<?php

namespace App\Http\Controllers\Reports;

use App\Models\Course;
use App\Models\StoryHistory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileReportController extends Controller
{
    /**
     * Display the profile report page
     */
    public function index(Request $request)
    {
        // Static data for UI preview
        $statistics = [
            'total_attempts' => 45,
            'total_quizzes' => 12,
            'total_points' => 1250,
            'average_score' => 83.3,
            'perfect_scores' => 8,
            'total_downloads' => 23,
            'wrong_answers' => 67,
            'current_stars' => 156,
        ];

        // Chart data for different time periods
        $chartData = [
            'daily' => [
                'labels' => ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'],
                'attempts' => [3, 5, 2, 7, 4, 6, 2],
                'scores' => [85, 92, 78, 88, 95, 90, 82],
            ],
            'monthly' => [
                'labels' => ['T1', 'T2', 'T3', 'T4', 'T5', 'T6'],
                'attempts' => [12, 15, 8, 20, 18, 22],
                'scores' => [82, 85, 78, 88, 90, 87],
            ],
            'yearly' => [
                'labels' => ['2022', '2023', '2024'],
                'attempts' => [45, 78, 95],
                'scores' => [75, 82, 88],
            ],
        ];

        // Recent activity data
        $recentActivity = [
            [
                'type' => 'quiz_completed',
                'title' => 'Đề thi Tiếng Anh lớp 12',
                'score' => 95,
                'date' => '2024-01-15',
                'time' => '14:30',
            ],
            [
                'type' => 'quiz_completed',
                'title' => 'Đề thi Toán lớp 11',
                'score' => 88,
                'date' => '2024-01-14',
                'time' => '16:45',
            ],
            [
                'type' => 'download',
                'title' => 'Tài liệu ôn tập Vật lý',
                'date' => '2024-01-13',
                'time' => '10:20',
            ],
            [
                'type' => 'quiz_completed',
                'title' => 'Đề thi Hóa học lớp 10',
                'score' => 92,
                'date' => '2024-01-12',
                'time' => '09:15',
            ],
        ];

        return inertia('Reports/ProfileReport', [
            'statistics' => $statistics,
            'chartData' => $chartData,
            'recentActivity' => $recentActivity,
            'learningSummary' => $this->buildLearningSummary($request),
        ]);
    }

    private function buildLearningSummary(Request $request): ?array
    {
        $user = $request->user();

        if ($user === null) {
            return null;
        }

        $histories = StoryHistory::query()
            ->where('user_id', $user->id)
            ->with([
                'course:id,slug,name,image',
                'lesson:id,course_id,name,order_number',
            ])
            ->orderByDesc('updated_at')
            ->get();

        $courseIds = $histories->pluck('course_id')->unique()->values();

        $courses = Course::query()
            ->whereIn('id', $courseIds)
            ->withCount('lessons')
            ->get(['id', 'slug', 'name', 'image'])
            ->keyBy('id');

        $totalTrackedLessons = (int) $courses->sum('lessons_count');
        $totalCompletedLessons = (int) $histories->where('is_done', true)->count();

        $inProgressStories = 0;
        $completedStories = 0;

        foreach ($courses as $course) {
            $courseHistories = $histories->where('course_id', $course->id);
            $doneCount = (int) $courseHistories->where('is_done', true)->count();
            $lessonsCount = (int) $course->lessons_count;

            if ($courseHistories->isNotEmpty() && $doneCount < $lessonsCount) {
                $inProgressStories++;
            }

            if ($lessonsCount > 0 && $doneCount >= $lessonsCount) {
                $completedStories++;
            }
        }

        $completionRate = $totalTrackedLessons > 0
            ? (int) round(($totalCompletedLessons / $totalTrackedLessons) * 100)
            : 0;

        $historiesByCourse = $histories->groupBy('course_id');

        $recentStories = $historiesByCourse
            ->map(function ($items) {
                return $items->sortByDesc('updated_at')->first();
            })
            ->sortByDesc('updated_at')
            ->take(5)
            ->map(function (StoryHistory $history) use ($historiesByCourse, $courses): array {
                $courseHistories = $historiesByCourse->get($history->course_id, collect());
                $completedLessons = (int) $courseHistories->where('is_done', true)->count();

                return [
                    'updated_at' => $history->updated_at?->toIso8601String(),
                    'course' => $history->course ? [
                        'slug' => $history->course->slug,
                        'name' => $history->course->name,
                        'image_url' => $history->course->image_url,
                        'lessons_count' => $courses->get($history->course_id)?->lessons_count ?? 0,
                    ] : null,
                    'latest_lesson' => $history->lesson ? [
                        'id' => $history->lesson->id,
                        'name' => $history->lesson->name,
                    ] : null,
                    'completed_lessons' => $completedLessons,
                ];
            })
            ->values()
            ->all();

        $recentLessons = $histories
            ->take(5)
            ->map(function (StoryHistory $history): array {
                return [
                    'updated_at' => $history->updated_at?->toIso8601String(),
                    'course' => $history->course ? [
                        'slug' => $history->course->slug,
                        'name' => $history->course->name,
                        'image_url' => $history->course->image_url,
                    ] : null,
                    'lesson' => $history->lesson ? [
                        'id' => $history->lesson->id,
                        'name' => $history->lesson->name,
                        'order_number' => $history->lesson->order_number,
                    ] : null,
                    'story_history' => [
                        'listening' => (bool) $history->listening,
                        'reading' => (bool) $history->reading,
                        'quiz' => (bool) $history->quiz,
                        'voice_acting' => (bool) $history->voice_acting,
                        'is_done' => (bool) $history->is_done,
                    ],
                ];
            })
            ->values()
            ->all();

        return [
            'metrics' => [
                'stories_in_progress' => $inProgressStories,
                'completed_lessons' => $totalCompletedLessons,
                'completed_stories' => $completedStories,
                'completion_rate' => $completionRate,
            ],
            'activity_totals' => [
                'listening' => (int) $histories->where('listening', true)->count(),
                'reading' => (int) $histories->where('reading', true)->count(),
                'quiz' => (int) $histories->where('quiz', true)->count(),
                'voice_acting' => (int) $histories->where('voice_acting', true)->count(),
                'is_done' => $totalCompletedLessons,
            ],
            'recent_stories' => $recentStories,
            'recent_lessons' => $recentLessons,
        ];
    }
}
