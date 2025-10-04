<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileReportController extends Controller
{
    /**
     * Display the profile report page
     */
    public function index()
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
        ]);
    }
}
