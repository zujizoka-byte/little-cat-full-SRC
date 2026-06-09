<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    public function index(): JsonResponse
    {
        $courses = Course::query()
            ->select('id', 'name', 'image', 'slug')
            ->with('tags:id,name,slug')
            ->orderBy('name')
            ->get()
            ->map(fn (Course $course) => [
                'id' => $course->id,
                'name' => $course->name,
                'slug' => $course->slug,
                'tags' => $course->tags->map(fn ($tag) => [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                ]),
                'image_url' => $course->image_url,
            ]);

        return response()->json([
            'data' => $courses,
        ]);
    }

    public function show(Course $course): JsonResponse
    {
        $course->loadMissing([
            'tags:id,name,slug',
            'lessons' => fn ($query) => $query
                ->select('lessons.id', 'lessons.name', 'lessons.course_id', 'lessons.video_id', 'lessons.order_number')
                ->with(['video:id,file_path']),
        ]);

        $lessons = $course->lessons->map(fn ($lesson) => [
            'id' => $lesson->id,
            'name' => $lesson->name,
            'video_url' => $lesson->video?->stream_url,
        ]);

        return response()->json([
            'data' => [
                'id' => $course->id,
                'name' => $course->name,
                'slug' => $course->slug,
                'tags' => $course->tags->map(fn ($tag) => [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                ]),
                'image_url' => $course->image_url,
                'lessons' => $lessons,
            ],
        ]);
    }
}
