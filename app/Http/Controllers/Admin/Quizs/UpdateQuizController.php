<?php

namespace App\Http\Controllers\Admin\Quizs;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UpdateQuizController extends Controller
{
    /**
     * Update the specified quiz in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'feature_image' => 'nullable|image|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'topic_id' => 'nullable|exists:topics,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'grade_level' => 'nullable|in:kindergarten,grade_1,grade_2,grade_3,grade_4,grade_5,grade_6,grade_7,grade_8,grade_9,grade_10,grade_11,grade_12',
            'difficulty' => 'nullable|integer|in:1,2,3',
            'time_limit' => 'nullable|integer|min:1',
            'total_questions' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('feature_image')) {
            $path = $request->file('feature_image')->store('quizzes', 'public');
            $validated['feature_image'] = $path;
        }

        $quiz->update($validated);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Bài thi đã được cập nhật thành công.');
    }
}


