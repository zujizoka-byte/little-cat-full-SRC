<?php

namespace App\Http\Controllers\Admin\Questions;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Questions\SaveQuestionRequest;
use App\Services\QuestionService;
use Illuminate\Support\Facades\DB;

class StoreQuestionController extends Controller
{
    protected $questionService;

    public function __construct(QuestionService $questionService)
    {
        $this->questionService = $questionService;
    }

    /**
     * Store a newly created question in storage.
     */
    public function store(SaveQuestionRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $this->questionService->save($request);
            });

            return redirect()->route('admin.questions.index')
                ->with('success', 'Câu hỏi đã được tạo thành công.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }
}

