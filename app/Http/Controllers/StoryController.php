<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class StoryController extends Controller
{
    public function index()
    {
        $courses = Course::query()
            ->select(['id', 'slug', 'name', 'description', 'image', 'price'])
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('Stories/Index', [
            'auth' => [
                'user' => Auth::user() ? [
                    'id' => Auth::user()->id,
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ] : null,
            ],
            'courses' => $courses,
        ]);
    }

    public function show(Course $course)
    {
        $course->load([
            'lessons' => function ($q) {
                $q->orderBy('created_at');
            },
            'lessons.video',
        ]);

        return Inertia::render('Stories/Show', [
            'course' => $course,
        ]);
    }

    public function listening(Course $course, Lesson $lesson)
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $course->load([
            'lessons' => function ($q) {
                $q->orderBy('created_at');
            },
            'lessons.video',
        ]);

        $lesson->load('video');

        return Inertia::render('Stories/Listening', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }
}

