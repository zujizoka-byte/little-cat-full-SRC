<?php

namespace App\Http\Controllers\Admin\Questions;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DeleteQuestionController extends Controller
{
    /**
     * Delete a question
     */
    public function destroy(Request $request, Question $question)
    {
        try {
            // Check if question has quiz attempts (results)
            $attemptCount = $question->quizAttemptAnswers()->count();

            if ($attemptCount > 0) {
                // If question has results, only allow soft delete
                $question->delete(); // This will soft delete due to SoftDeletes trait

                return redirect()->back()->with('warning',
                    "Câu hỏi đã được xóa mềm vì nó có {$attemptCount} kết quả thi. Câu hỏi vẫn tồn tại trong database nhưng không hiển thị."
                );
            }

            // Force delete the question (hard delete)
            $question->delete();

            return redirect()->back()->with('success', 'Câu hỏi đã được xóa vĩnh viễn thành công.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi xóa câu hỏi: ' . $e->getMessage());
        }
    }

    /**
     * Bulk delete questions
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'integer|exists:questions,id'
        ]);

        try {
            $questionIds = $request->question_ids;
            $deletedCount = 0;
            $softDeletedCount = 0;
            $errorMessages = [];

            foreach ($questionIds as $questionId) {
                $question = Question::find($questionId);

                if (!$question) {
                    continue;
                }

                // Check if question has quiz attempts (results)
                $attemptCount = $question->quizAttemptAnswers()->count();

                if ($attemptCount > 0) {
                    // Soft delete if has results
                    $question->delete();
                    $softDeletedCount++;
                    continue;
                }

                // Check if question is being used in any quizzes
                $quizCount = $question->quizzes()->count();

                if ($quizCount > 0) {
                    $errorMessages[] = "Câu hỏi ID {$questionId} không thể xóa vì đang được sử dụng trong {$quizCount} đề thi.";
                    continue;
                }

                // If no results and not in quizzes, perform hard delete
                // Delete related data
                $question->options()->delete();
                $question->userAnswers()->delete();
                $question->quizAttemptAnswers()->delete();

                // Force delete the question
                $question->forceDelete();
                $deletedCount++;
            }

            $message = "Đã xóa thành công {$deletedCount} câu hỏi vĩnh viễn";
            if ($softDeletedCount > 0) {
                $message .= ", {$softDeletedCount} câu hỏi đã được xóa mềm (có kết quả thi)";
            }
            if (!empty($errorMessages)) {
                $message .= ". Một số câu hỏi không thể xóa: " . implode(' ', $errorMessages);
            }

            return redirect()->back()->with(
                empty($errorMessages) ? 'success' : 'warning',
                $message
            );

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi xóa hàng loạt câu hỏi: ' . $e->getMessage());
        }
    }
}
