<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index()
    {
        // Get statistics from database
        $statistics = [
            'totalUsers' => \App\Models\User::count(),
            'totalQuestions' => \App\Models\Question::count(),
            'totalQuizzes' => \App\Models\Quiz::count(),
            'totalAttempts' => \App\Models\QuizAttempt::count(),
        ];

        // Get recent activities
        $recentActivities = [
            [
                'id' => 1,
                'description' => 'Người dùng mới đăng ký: Nguyễn Văn A',
                'time' => '5 phút trước'
            ],
            [
                'id' => 2,
                'description' => 'Câu hỏi mới được tạo: Toán lớp 5',
                'time' => '10 phút trước'
            ],
            [
                'id' => 3,
                'description' => 'Bài thi được hoàn thành: Kiểm tra Tiếng Việt',
                'time' => '15 phút trước'
            ]
        ];

        return Inertia::render('Admin/Dashboard', [
            'statistics' => $statistics,
            'recentActivities' => $recentActivities
        ]);
    }
}
