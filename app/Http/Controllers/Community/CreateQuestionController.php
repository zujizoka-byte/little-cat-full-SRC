<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Inertia\Inertia;

class CreateQuestionController extends Controller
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
}
