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
            ->orderBy('name')
            ->get()
            ->map(fn (Course $course) => [
                'id' => $course->id,
                'name' => $course->name,
                'slug' => $course->slug,
                'image_url' => $course->image_url,
            ]);

        return response()->json([
            'data' => $courses,
        ]);
    }
}
