<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommunityQuestionController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        if (!$userId) {
            abort(403, 'Unauthorized');
        }

        $query = Question::query()
            ->select([
                'id',
                'subject_id',
                'question_text',
                'content_type',
                'question_type',
                'updated_at',
            ])
            ->with(['subject:id,name']);

        // Only filter by user_id if user is not admin
        if (Auth::user()->type !== User::TYPE_ADMIN) {
            $query->where('user_id', $userId);
        }

        $query->orderBy('updated_at', 'desc');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('question_text', 'like', "%{$search}%")
                    ->orWhere('instruction', 'like', "%{$search}%");
            });
        }

        // Apply question type filter
        if ($request->filled('question_type')) {
            $query->where('question_type', $request->get('question_type'));
        }

        // Paginate results
        $questions = $query->paginate(15)->withQueryString();

        return Inertia::render('Community/Questions/QuestionList', [
            'questions' => $questions,
        ]);
    }

    public function create()
    {
        return Inertia::render('Community/Questions/QuestionForm');
    }

    public function edit(Question $question)
    {
        // Ensure user can only edit their own questions, unless they are admin
        if (Auth::user()->type !== User::TYPE_ADMIN && $question->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return Inertia::render('Community/Questions/QuestionForm', [
            'question' => $question,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = Auth::id();
        $question = Question::create($data);
        return redirect()->route('bank-questions.edit', $question)->with('success', 'Question created successfully');
    }

    public function update(Request $request, Question $question)
    {
        // Ensure user can only update their own questions, unless they are admin
        if (Auth::user()->type !== User::TYPE_ADMIN && $question->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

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
    public function test(Question $question)
    {
        return Inertia::render('Community/Questions/PreviewQuestion', [
            'question' => $question,
        ]);
    }
}
