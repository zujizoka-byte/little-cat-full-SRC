<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $courses = Course::query()
            ->select('id', 'name', 'image', 'slug')
            ->with('tags:id,name,slug')
            ->orderBy('name')
            ->get();

        return CourseResource::collection($courses);
    }

    public function show(Course $course): CourseResource
    {
        $course->loadMissing([
            'tags:id,name,slug',
            'lessons' => fn ($query) => $query
                ->select('lessons.id', 'lessons.name', 'lessons.course_id', 'lessons.video_id', 'lessons.order_number')
                ->with(['video:id,file_path,voice_acting_file,subtitle_vtt']),
        ]);

        return new CourseResource($course);
    }
}
