<?php

namespace App\Http\Controllers\Admin\Questions;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Questions\SaveQuestionRequest;
use App\Models\Question;
use App\Services\QuestionService;
use Illuminate\Support\Facades\DB;

class UpdateQuestionController extends Controller
{
    protected $questionService;

    public function __construct(QuestionService $questionService)
    {
        $this->questionService = $questionService;
    }

    /**
     * Update the specified question in storage.
     */
    public function update(SaveQuestionRequest $request, Question $question)
    {
        try {
            DB::transaction(function () use ($request, $question) {
                $this->questionService->save($request, $question);
            });

            return redirect()->back()
                ->with('success', 'Câu hỏi đã được cập nhật thành công.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }
}
