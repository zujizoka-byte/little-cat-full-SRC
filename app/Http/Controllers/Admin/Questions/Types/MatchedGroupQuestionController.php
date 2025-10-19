<?php

namespace App\Http\Controllers\Admin\Questions\Types;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;

class MatchedGroupQuestionController extends Controller
{
    /**
     * Show the form for creating a new matched group question.
     */
    public function create(Request $request)
    {
        $subjects = Subject::orderBy('name')->get();
        $quizzes = Quiz::orderBy('title')->get();

        // Get available grade levels
        $gradeLevels = [
            'kindergarten' => 'Mầm non',
            'grade_1' => 'Lớp 1',
            'grade_2' => 'Lớp 2',
            'grade_3' => 'Lớp 3',
            'grade_4' => 'Lớp 4',
            'grade_5' => 'Lớp 5',
            'grade_6' => 'Lớp 6',
            'grade_7' => 'Lớp 7',
            'grade_8' => 'Lớp 8',
            'grade_9' => 'Lớp 9',
            'grade_10' => 'Lớp 10',
            'grade_11' => 'Lớp 11',
            'grade_12' => 'Lớp 12'
        ];

        // Get available levels
        $levels = [
            'easy' => 'Dễ',
            'medium' => 'Trung bình',
            'hard' => 'Khó'
        ];

        return Inertia::render('Admin/Questions/Types/FormQuestionMatchedGroup', [
            'subjects' => $subjects,
            'quizzes' => $quizzes,
            'gradeLevels' => $gradeLevels,
            'levels' => $levels,
            'questionType' => 'matched_group'
        ]);
    }

    /**
     * Store a newly created matched group question.
     */
    public function store(Request $request)
    {
        // Force content_type to 'text' for matched_group questions
        $request->merge(['content_type' => 'text']);

        $validator = Validator::make($request->all(), [
            'subject_id' => 'required|exists:subjects,id',
            'quiz_id' => 'required|exists:quizzes,id',
            'question_text' => 'required|string|max:1000',
            'instruction' => 'nullable|string|max:1000',
            'content_type' => 'required|in:text',
            'words' => 'required|array|min:1',
            'words.*' => 'required|string|max:50',
            'groups' => 'required|array|min:1',
            'groups.*.id' => 'required|string',
            'groups.*.name' => 'required|string|max:100',
            'groups.*.words' => 'required|array',
            'groups.*.words.*' => 'required|string',
            'points' => 'required|integer|min:1|max:100',
            'order_index' => 'required|integer|min:1',
            'level' => 'required|in:easy,medium,hard',
            'grade_level' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validate that all words in groups exist in the words array
        $allWords = $request->words;
        $groupWords = [];
        foreach ($request->groups as $group) {
            foreach ($group['words'] as $word) {
                $groupWords[] = $word;
            }
        }

        $invalidWords = array_diff($groupWords, $allWords);
        if (!empty($invalidWords)) {
            return redirect()->back()
                ->withErrors(['groups' => 'Tất cả từ trong các nhóm phải có trong danh sách từ.'])
                ->withInput();
        }

        // Create correct answer mapping
        $correctAnswer = [];
        foreach ($request->groups as $group) {
            foreach ($group['words'] as $word) {
                $correctAnswer[$word] = $group['id'];
            }
        }

        // Create question data
        $questionData = [
            'words' => $request->words,
            'groups' => $request->groups
        ];

        $question = Question::create([
            'subject_id' => $request->subject_id,
            'quiz_id' => $request->quiz_id,
            'question_text' => $request->question_text,
            'instruction' => $request->instruction,
            'content_type' => $request->content_type,
            'question_type' => 'matched_group',
            'question_data' => $questionData,
            'correct_answer' => $correctAnswer,
            'points' => $request->points,
            'order_index' => $request->order_index,
            'level' => $request->level,
            'grade_level' => $request->grade_level,
        ]);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Câu hỏi phân nhóm từ đã được tạo thành công!');
    }

    /**
     * Show the form for editing the specified matched group question.
     */
    public function edit(Question $question)
    {
        if ($question->question_type !== 'matched_group') {
            abort(404, 'Loại câu hỏi không hợp lệ');
        }

        $subjects = Subject::orderBy('name')->get();
        $quizzes = Quiz::orderBy('title')->get();

        // Get available grade levels
        $gradeLevels = [
            'kindergarten' => 'Mầm non',
            'grade_1' => 'Lớp 1',
            'grade_2' => 'Lớp 2',
            'grade_3' => 'Lớp 3',
            'grade_4' => 'Lớp 4',
            'grade_5' => 'Lớp 5',
            'grade_6' => 'Lớp 6',
            'grade_7' => 'Lớp 7',
            'grade_8' => 'Lớp 8',
            'grade_9' => 'Lớp 9',
            'grade_10' => 'Lớp 10',
            'grade_11' => 'Lớp 11',
            'grade_12' => 'Lớp 12'
        ];

        // Get available levels
        $levels = [
            'easy' => 'Dễ',
            'medium' => 'Trung bình',
            'hard' => 'Khó'
        ];

        return Inertia::render('Admin/Questions/Types/FormQuestionMatchedGroup', [
            'subjects' => $subjects,
            'quizzes' => $quizzes,
            'gradeLevels' => $gradeLevels,
            'levels' => $levels,
            'questionType' => 'matched_group',
            'question' => $question,
            'isEdit' => true
        ]);
    }

    /**
     * Update the specified matched group question.
     */
    public function update(Request $request, Question $question)
    {
        if ($question->question_type !== 'matched_group') {
            abort(404, 'Loại câu hỏi không hợp lệ');
        }

        // Force content_type to 'text' for matched_group questions
        $request->merge(['content_type' => 'text']);

        $validator = Validator::make($request->all(), [
            'subject_id' => 'required|exists:subjects,id',
            'quiz_id' => 'required|exists:quizzes,id',
            'question_text' => 'required|string|max:1000',
            'instruction' => 'nullable|string|max:1000',
            'content_type' => 'required|in:text',
            'words' => 'required|array|min:1',
            'words.*' => 'required|string|max:50',
            'groups' => 'required|array|min:1',
            'groups.*.id' => 'required|string',
            'groups.*.name' => 'required|string|max:100',
            'groups.*.words' => 'required|array',
            'groups.*.words.*' => 'required|string',
            'points' => 'required|integer|min:1|max:100',
            'order_index' => 'required|integer|min:1',
            'level' => 'required|in:easy,medium,hard',
            'grade_level' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validate that all words in groups exist in the words array
        $allWords = $request->words;
        $groupWords = [];
        foreach ($request->groups as $group) {
            foreach ($group['words'] as $word) {
                $groupWords[] = $word;
            }
        }

        $invalidWords = array_diff($groupWords, $allWords);
        if (!empty($invalidWords)) {
            return redirect()->back()
                ->withErrors(['groups' => 'Tất cả từ trong các nhóm phải có trong danh sách từ.'])
                ->withInput();
        }

        // Create correct answer mapping
        $correctAnswer = [];
        foreach ($request->groups as $group) {
            foreach ($group['words'] as $word) {
                $correctAnswer[$word] = $group['id'];
            }
        }

        // Create question data
        $questionData = [
            'words' => $request->words,
            'groups' => $request->groups
        ];

        $question->update([
            'subject_id' => $request->subject_id,
            'quiz_id' => $request->quiz_id,
            'question_text' => $request->question_text,
            'instruction' => $request->instruction,
            'content_type' => $request->content_type,
            'question_data' => $questionData,
            'correct_answer' => $correctAnswer,
            'points' => $request->points,
            'order_index' => $request->order_index,
            'level' => $request->level,
            'grade_level' => $request->grade_level,
        ]);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Câu hỏi phân nhóm từ đã được cập nhật thành công!');
    }
}
