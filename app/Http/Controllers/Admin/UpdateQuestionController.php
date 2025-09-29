<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class UpdateQuestionController extends Controller
{
    /**
     * Update the specified question in storage.
     */
    public function update(Request $request, Question $question)
    {

        // Simple validation for now
        $validated = $request->validate([
            'question_text' => 'required|string|max:2000',
            'instruction' => 'nullable|string|max:1000',
            'subject_id' => 'required|exists:subjects,id',
            'grade_level' => 'required|string',
            'question_type' => 'required|string',
            'level' => 'required|string|in:easy,medium,hard',
            'points' => 'required|integer|min:1|max:100',
            'question_data' => 'nullable|array',
            'correct_answer' => 'nullable|array'
        ]);

        // Update the question
        $question->update([
            'question_text' => $validated['question_text'],
            'instruction' => $validated['instruction'],
            'subject_id' => $validated['subject_id'],
            'grade_level' => $validated['grade_level'],
            'question_type' => $validated['question_type'],
            'level' => $validated['level'],
            'points' => $validated['points'],
            'question_data' => $validated['question_data'] ?? null,
            'correct_answer' => $validated['correct_answer']
        ]);

        // Handle question options if provided
        if ($request->has('options') && is_array($request->options)) {
            // Delete existing options
            $question->options()->delete();

            // Create new options
            foreach ($request->options as $index => $option) {
                $question->options()->create([
                    'option_type' => $option['option_type'] ?? 'text',
                    'content' => $option['content'] ?? $option['text'] ?? '',
                    'is_correct' => $option['is_correct'] ?? false,
                    'order_index' => $index
                ]);
            }
        }

        return redirect()->route('admin.questions.index')
            ->with('success', 'Câu hỏi đã được cập nhật thành công.');
    }
}
