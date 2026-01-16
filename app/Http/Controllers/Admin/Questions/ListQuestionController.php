<?php

namespace App\Http\Controllers\Admin\Questions;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ListQuestionController extends Controller
{
    /**
     * Display a listing of questions with pagination and filters.
     */
    public function index(Request $request)
    {
        $query = Question::with(['subject', 'options']);

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('question_text', 'like', "%{$search}%")
                  ->orWhere('instruction', 'like', "%{$search}%");
            });
        }

        // Apply quiz filter
        if ($request->filled('quiz_id')) {
            $query->where('quiz_id', $request->get('quiz_id'));
        }

        // Apply subject filter
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->get('subject_id'));
        }

        // Apply grade level filter
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->get('grade_level'));
        }

        // Apply type filter
        if ($request->filled('type')) {
            $query->where('type', $request->get('type'));
        }

        // Apply level filter
        if ($request->filled('level')) {
            $query->where('level', $request->get('level'));
        }

        // Order by latest first
        $query->orderBy('updated_at', 'desc');

        // Paginate results
        $questions = $query->paginate(15)->withQueryString();

        // Get subjects for filter dropdown
        $subjects = Subject::orderBy('name')->get();

        // Get quizzes for filter dropdown
        $quizzes = Quiz::orderBy('title')->get();

        // Get available grade levels
        $grades = Question::distinct('grade_level')
            ->whereNotNull('grade_level')
            ->orderBy('grade_level')
            ->pluck('grade_level')
            ->toArray();

        // Get available question types
        $questionTypes = [
            'multiple_choice' => 'Trắc nghiệm',
            'true_false' => 'Đúng/Sai',
            'fill_blank' => 'Điền chỗ trống',
            'matching' => 'Ghép cặp',
            'select_number' => 'Chọn số',
            'sort_numbers' => 'Sắp xếp số',
            'comparison' => 'So sánh',
            'unscramble_word' => 'Sắp xếp chữ cái'
        ];

        // Get available levels
        $levels = [
            'easy' => 'Dễ',
            'medium' => 'Trung bình',
            'hard' => 'Khó'
        ];

        return Inertia::render('Admin/Questions/Index', [
            'questions' => $questions,
            'subjects' => $subjects,
            'quizzes' => $quizzes,
            'grades' => $grades,
            'questionTypes' => $questionTypes,
            'levels' => $levels,
            'filters' => $request->only(['search', 'quiz_id', 'subject_id', 'grade_level', 'type', 'level'])
        ]);
    }


    /**
     * Store a newly created question in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:2000',
            'instruction' => 'nullable|string|max:1000',
            'subject_id' => 'required|exists:subjects,id',
            'grade_level' => 'required|integer|min:1|max:12',
            'type' => 'required|string|in:multiple_choice,true_false,fill_blank,matching,select_number,sort_numbers,comparison',
            'level' => 'required|string|in:easy,medium,hard',
            'correct_answer' => 'required|string',
            'options' => 'nullable|array',
            'options.*.text' => 'required_with:options|string|max:500',
            'options.*.is_correct' => 'boolean'
        ]);

        $question = Question::create($validated);

        // Create question options if provided
        if ($request->has('options') && is_array($request->options)) {
            foreach ($request->options as $option) {
                $question->options()->create([
                    'text' => $option['text'],
                    'is_correct' => $option['is_correct'] ?? false
                ]);
            }
        }

        return redirect()->route('admin.questions.index')
            ->with('success', 'Câu hỏi đã được tạo thành công.');
    }

    /**
     * Display the specified question.
     */
    public function show(Question $question)
    {
        $question->load(['subject', 'options']);

        return Inertia::render('Admin/Questions/Show', [
            'question' => $question
        ]);
    }


    /**
     * Remove the specified question from storage.
     */
    public function destroy(Question $question)
    {
        // Delete related question options first
        $question->options()->delete();

        // Delete the question
        $question->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Câu hỏi đã được xóa thành công.');
    }

    /**
     * Bulk delete questions.
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'exists:questions,id'
        ]);

        $questions = Question::whereIn('id', $validated['question_ids']);

        // Delete related question options first
        foreach ($questions->get() as $question) {
            $question->options()->delete();
        }

        // Delete the questions
        $questions->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Đã xóa ' . count($validated['question_ids']) . ' câu hỏi thành công.');
    }

    /**
     * Duplicate a question.
     */
    public function duplicate(Question $question)
    {
        $newQuestion = $question->replicate();
        $newQuestion->question_text = $question->question_text . ' (Bản sao)';
        $newQuestion->save();

        // Duplicate question options
        foreach ($question->options as $option) {
            $newOption = $option->replicate();
            $newOption->question_id = $newQuestion->id;
            $newOption->save();
        }

        return redirect()->route('admin.questions.index')
            ->with('success', 'Câu hỏi đã được sao chép thành công.');
    }
}
