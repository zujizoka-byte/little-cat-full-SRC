<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminSettingController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Settings/Index');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:1000',
            'admin_email' => 'required|email',
            'max_questions_per_quiz' => 'required|integer|min:1|max:100',
            'quiz_time_limit' => 'required|integer|min:1|max:300'
        ]);

        // In a real application, you would save these to a settings table or config file
        // For now, we'll just return success

        return redirect()->route('admin.settings')
            ->with('success', 'Cài đặt đã được cập nhật thành công.');
    }

    public function logs()
    {
        // In a real application, you would read from log files
        $logs = [
            [
                'id' => 1,
                'level' => 'info',
                'message' => 'User logged in successfully',
                'timestamp' => now()->subMinutes(5)->toISOString()
            ],
            [
                'id' => 2,
                'level' => 'warning',
                'message' => 'Failed login attempt',
                'timestamp' => now()->subMinutes(10)->toISOString()
            ]
        ];

        return Inertia::render('Admin/Settings/Logs', compact('logs'));
    }

    public function clearLogs()
    {
        // In a real application, you would clear the log files
        return redirect()->route('admin.logs')
            ->with('success', 'Nhật ký đã được xóa thành công.');
    }
}
