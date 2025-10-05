<?php

namespace App\Http\Controllers\Admin\Quizs;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use Inertia\Inertia;

class EditQuizController extends Controller
{
    /**
     * Show the form for editing the specified quiz.
     */
    public function edit(Quiz $quiz)
    {
        $quiz->load(['subject', 'topic']);

        $subjects = Subject::orderBy('name')->get();
        $topics = Topic::orderBy('name')->get();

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
            'grade_12' => 'Lớp 12',
        ];

        $difficulties = [
            1 => 'Dễ',
            2 => 'Trung bình',
            3 => 'Khó',
        ];

        return Inertia::render('Admin/Quizs/Edit', [
            'quiz' => $quiz,
            'subjects' => $subjects,
            'topics' => $topics,
            'gradeLevels' => $gradeLevels,
            'difficulties' => $difficulties,
        ]);
    }
}


