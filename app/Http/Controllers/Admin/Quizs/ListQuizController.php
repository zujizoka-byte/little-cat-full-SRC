<?php

namespace App\Http\Controllers\Admin\Quizs;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ListQuizController extends Controller
{
    /**
     * Display a listing of quizzes with pagination and filters.
     */
    public function index(Request $request)
    {
        $query = Quiz::with(['subject']);

        // Search by title or description or topic
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('topic', 'like', "%{$search}%");
            });
        }

        // Subject filter
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->get('subject_id'));
        }

        // Grade level filter
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->get('grade_level'));
        }

        // Difficulty filter
        if ($request->filled('difficulty')) {
            $query->where('difficulty', (int) $request->get('difficulty'));
        }

        // Active filter
        if ($request->filled('is_active')) {
            $isActive = filter_var($request->get('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (!is_null($isActive)) {
                $query->where('is_active', $isActive);
            }
        }

        $query->orderBy('updated_at', 'desc');

        $quizzes = $query->paginate(15)->withQueryString();

        $subjects = Subject::orderBy('name')->get();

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

        return Inertia::render('Admin/Quizs/ListQuiz', [
            'quizzes' => $quizzes,
            'subjects' => $subjects,
            'gradeLevels' => $gradeLevels,
            'difficulties' => $difficulties,
            'filters' => $request->only(['search', 'subject_id', 'grade_level', 'difficulty', 'is_active'])
        ]);
    }
}


