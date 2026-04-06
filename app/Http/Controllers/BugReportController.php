<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BugReportController extends Controller
{
    /**
     * Store a newly created bug report in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:10|max:5000',
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'nullable|exists:lessons,id',
            'screen_url' => 'nullable|url',
        ]);

        $validated['user_id'] = Auth::id();

        BugReport::create($validated);

        return response()->json(['message' => 'success']);
    }
}
