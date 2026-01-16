<?php

namespace App\Http\Controllers\Admin\Questions;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Subject;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EditQuestionController extends Controller
{
    /**
     * Show the form for editing the specified question.
     */
    public function edit(Question $question)
    {
        $question->load(['subject', 'options', 'quiz']);
        $subjects = Subject::orderBy('name')->get();
        $quizzes = Quiz::orderBy('title')->get();

        // Get available question types
        $questionTypes = [
            'multiple_choice' => 'Trắc nghiệm',
            'true_false' => 'Đúng/Sai',
            'fill_blank' => 'Điền chỗ trống',
            'matching' => 'Ghép cặp',
            'select_number' => 'Chọn số',
            'sort_numbers' => 'Sắp xếp số',
            'comparison' => 'So sánh',
            'fill_sequence' => 'Điền dãy số',
            'drag_drop' => 'Kéo thả',
            'image_selection' => 'Chọn hình ảnh',
            'clock_interactive' => 'Đồng hồ tương tác',
            'ordering' => 'Sắp xếp',
            'calculation' => 'Tính toán',
            'word_problem' => 'Bài toán có lời văn',
            'interactive_coloring' => 'Tô màu tương tác',
            'unscramble_word' => 'Sắp xếp chữ cái'
        ];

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

        return Inertia::render('Admin/Questions/Edit', [
            'question' => $question,
            'subjects' => $subjects,
            'quizzes' => $quizzes,
            'questionTypes' => $questionTypes,
            'gradeLevels' => $gradeLevels,
            'levels' => $levels
        ]);
    }
}
