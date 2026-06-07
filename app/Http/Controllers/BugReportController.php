<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
            'question_id' => 'nullable|integer|exists:questions,id',
            'screen_url' => 'nullable|url',
        ]);

        $questionId = isset($validated['question_id'])
            ? (int) $validated['question_id']
            : null;
        unset($validated['question_id']);

        if ($questionId) {
            $validated['content'] = rtrim((string) $validated['content'])
                ."\n\nquestion_id: {$questionId}";
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = BugReport::STATUS_OPEN;

        DB::transaction(function () use ($validated, $questionId) {
            BugReport::create($validated);

            if ($questionId) {
                $this->softDeleteReportedQuestion(
                    $questionId,
                    $validated['lesson_id'] ?? null
                );
            }
        });

        return response()->json(['message' => 'success']);
    }

    private function softDeleteReportedQuestion(int $questionId, ?string $lessonId): void
    {
        $question = Question::query()->find($questionId);
        if ($question === null) {
            return;
        }

        if ($lessonId !== null) {
            $lessonQuizId = Lesson::query()
                ->whereKey($lessonId)
                ->value('quiz_id');

            if (
                $lessonQuizId === null
                || (int) $question->quiz_id !== (int) $lessonQuizId
            ) {
                return;
            }
        }

        $quizId = $question->quiz_id;
        $question->delete();

        if ($quizId) {
            Quiz::query()
                ->whereKey($quizId)
                ->update([
                    'total_questions' => Question::query()
                        ->where('quiz_id', $quizId)
                        ->count(),
                ]);
        }
    }
}
