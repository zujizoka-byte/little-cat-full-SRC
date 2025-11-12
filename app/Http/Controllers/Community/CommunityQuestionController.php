<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Inertia\Inertia;
use Illuminate\Http\Request;

class CommunityQuestionController extends Controller
{
    public function create()
    {
        return Inertia::render('Community/Questions/QuestionForm');
    }

    public function edit(Question $question)
    {
        return Inertia::render('Community/Questions/QuestionForm', [
            'question' => $question,
        ]);
    }

    public function store(Request $request)
    {
        $question = Question::create($request->all());
        return redirect()->route('bank-questions.edit', $question)->with('success', 'Question created successfully');
    }

    public function update(Request $request, Question $question)
    {
        $question->update($request->all());

        // Return JSON response for AJAX requests
        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Question updated successfully',
                'data' => $question,
            ]);
        }

        return redirect()->route('bank-questions.edit', $question)->with('success', 'Question updated successfully');
    }
}
