<?php

namespace App\Http\Controllers\Admin\Stories;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\Stories\StoryLessonImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class StoryLessonImportController extends Controller
{
    public function __construct(
        private readonly StoryLessonImportService $importService,
    ) {}

    public function browse(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->exists, 404);

        try {
            $data = $this->importService->browse($request->query('prefix'));
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage() ?: 'Không thể đọc thư mục S3.',
            ], 500);
        }

        return response()->json([
            'default_root_prefix' => $this->importService->defaultRootPrefix(),
            'browse' => $data,
        ]);
    }

    public function preview(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->exists, 404);

        $validated = $request->validate([
            'prefix' => ['required', 'string', 'max:1024'],
            'include_voice_acting' => ['sometimes', 'boolean'],
        ]);

        try {
            $preview = $this->importService->preview(
                $course,
                $validated['prefix'],
                (bool) ($validated['include_voice_acting'] ?? false)
            );
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Không thể xem trước danh sách bài học.',
            ], 500);
        }

        return response()->json(['preview' => $preview]);
    }

    public function store(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->exists, 404);

        $validated = $request->validate([
            'prefix' => ['required', 'string', 'max:1024'],
            'include_voice_acting' => ['sometimes', 'boolean'],
        ]);

        try {
            $stats = $this->importService->import(
                $course,
                $validated['prefix'],
                (bool) ($validated['include_voice_acting'] ?? false),
                $request->user()?->id
            );
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Import thất bại.',
            ], 500);
        }

        return response()->json([
            'message' => 'Đã import bài học từ S3.',
            'stats' => $stats,
        ]);
    }

    public function repair(Request $request, Course $course): JsonResponse
    {
        abort_unless($course->exists, 404);

        $validated = $request->validate([
            'prefix' => ['required', 'string', 'max:1024'],
            'include_voice_acting' => ['sometimes', 'boolean'],
        ]);

        try {
            $stats = $this->importService->repair(
                $course,
                $validated['prefix'],
                (bool) ($validated['include_voice_acting'] ?? false),
                $request->user()?->id
            );
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Sửa dữ liệu import thất bại.',
            ], 500);
        }

        return response()->json([
            'message' => 'Đã sửa liên kết video/lesson từ S3.',
            'stats' => $stats,
        ]);
    }
}
