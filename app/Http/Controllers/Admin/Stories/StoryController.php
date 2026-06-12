<?php

namespace App\Http\Controllers\Admin\Stories;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Tag;
use App\Models\Video;
use App\Services\ImageWebpConverter;
use App\Services\Stories\CourseImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class StoryController extends Controller
{
    public function __construct(
        private readonly ImageWebpConverter $webpConverter,
        private readonly CourseImageService $courseImageService,
    ) {}

    public function index(Request $request): Response
    {
        $query = Course::query()
            ->withCount('lessons')
            ->with(['tags:id,name']);

        if ($request->filled('search')) {
            $search = (string) $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%')
                    ->orWhere('id', 'like', '%'.$search.'%');
            });
        }

        if ($request->has('is_draft') && $request->input('is_draft') !== '') {
            $query->where(
                'is_draft',
                filter_var($request->input('is_draft'), FILTER_VALIDATE_BOOLEAN)
            );
        }

        if ($request->filled('tag_id')) {
            $tagId = (string) $request->input('tag_id');
            $query->whereHas('tags', function ($q) use ($tagId) {
                $q->where('tags.id', $tagId);
            });
        }

        if ($request->filled('level')) {
            $level = (string) $request->input('level');
            if (in_array($level, ['easy', 'medium', 'hard'], true)) {
                $query->where('level', $level);
            }
        }

        $courses = $query
            ->orderBy('order_by')
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Stories/Index', [
            'courses' => $courses,
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'levelOptions' => $this->levelOptions(),
            'filters' => $request->only(['search', 'is_draft', 'tag_id', 'level']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Stories/Create', [
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'levelOptions' => $this->levelOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->storyValidationRules());

        $image = 'courses/placeholder.png';
        if (! empty($validated['image']) && str_starts_with($validated['image'], 'data:image/')) {
            $image = $this->storeStoryImage($validated['image']);
        }

        $course = Course::query()->create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? '',
            'image' => $image,
            'level' => $validated['level'],
            'is_draft' => $validated['is_draft'],
            'order_by' => (int) ($validated['order_by'] ?? 0),
            'seo_tittle' => $validated['seo_tittle'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
            'price' => $validated['price'] ?? null,
        ]);

        $course->tags()->sync($validated['tag_ids'] ?? []);
        $course->categories()->sync($validated['category_ids'] ?? []);

        return redirect()
            ->route('admin.stories.index')
            ->with('success', 'Đã tạo story.');
    }

    public function edit(Course $course): Response
    {
        $course->load(['tags:id,name', 'categories:id,name']);

        return Inertia::render('Admin/Stories/Edit', [
            'course' => $this->formatCourse($course),
            'tags' => Tag::query()->orderBy('name')->get(['id', 'name']),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'levelOptions' => $this->levelOptions(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate(
            $this->storyValidationRules(courseId: $course->id)
        );

        $image = $validated['image'] ?? $course->image;
        if (! empty($image) && str_starts_with($image, 'data:image/')) {
            $image = $this->storeStoryImage($image, $course->image);
        }

        $course->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'image' => $image,
            'level' => $validated['level'],
            'is_draft' => $validated['is_draft'],
            'order_by' => (int) ($validated['order_by'] ?? 0),
            'seo_tittle' => $validated['seo_tittle'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
            'price' => $validated['price'] ?? null,
        ]);

        $course->tags()->sync($validated['tag_ids'] ?? []);
        $course->categories()->sync($validated['category_ids'] ?? []);

        return redirect()
            ->route('admin.stories.index')
            ->with('success', 'Đã cập nhật story.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('admin.stories.index')
            ->with('success', 'Đã xóa story.');
    }

    public function convertImageToWebp(Course $course): JsonResponse
    {
        try {
            $this->courseImageService->convertToWebpInPlace((string) $course->image);
            $course->refresh();

            return response()->json([
                'message' => 'Đã convert ảnh sang WebP (giữ nguyên đường dẫn trên S3).',
                'course' => [
                    'image' => $course->image,
                    'image_url' => $course->image_url,
                    'image_can_convert_to_webp' => $this->courseImageService->canConvertToWebp($course->image),
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('story.convert-image-webp failed', [
                'course_id' => $course->id,
                'image' => $course->image,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => $e->getMessage() !== ''
                    ? $e->getMessage()
                    : 'Không thể convert ảnh sang WebP.',
            ], 500);
        }
    }

    public function lessons(Course $course): Response
    {
        $course->load([
            'lessons' => function ($q) {
                $q->with('video:id,name,file_path,voice_acting_file');
            },
        ]);

        return Inertia::render('Admin/Stories/Lessons', [
            'course' => [
                'id' => $course->id,
                'slug' => $course->slug,
                'name' => $course->name,
                'image_url' => $course->image_url,
            ],
            'lessons' => $course->lessons
                ->map(fn (Lesson $lesson) => $this->formatLesson($lesson, includeVideo: true))
                ->values(),
        ]);
    }

    public function searchVideos(Request $request): JsonResponse
    {
        $search = trim((string) $request->get('search', ''));

        $query = Video::query()->select(['id', 'name', 'file_path', 'voice_acting_file']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('id', 'like', '%'.$search.'%')
                    ->orWhere('file_path', 'like', '%'.$search.'%')
                    ->orWhere('voice_acting_file', 'like', '%'.$search.'%');
            });
        }

        $videos = $query
            ->orderBy('name')
            ->limit(50)
            ->get()
            ->map(fn (Video $video) => $this->formatVideo($video));

        return response()->json(['videos' => $videos]);
    }

    public function reorderLessons(Request $request, Course $course): JsonResponse
    {
        $canonicalIds = $course->lessons()
            ->orderByRaw('(order_number = 0)')
            ->orderBy('order_number')
            ->orderBy('created_at')
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        $data = $request->validate([
            'lesson_ids' => ['required', 'array'],
            'lesson_ids.*' => [
                'string',
                Rule::exists('lessons', 'id')
                    ->where('course_id', $course->id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $incoming = array_values(array_map('strval', $data['lesson_ids']));
        $incomingSorted = $incoming;
        sort($incomingSorted);

        if ($incomingSorted !== $canonicalIds) {
            return response()->json([
                'message' => 'Danh sách bài học không khớp khóa học.',
            ], 422);
        }

        DB::transaction(function () use ($incoming): void {
            foreach ($incoming as $index => $lessonId) {
                Lesson::query()
                    ->where('id', $lessonId)
                    ->update(['order_number' => $index + 1]);
            }
        });

        return response()->json(['message' => 'Đã lưu thứ tự bài học.']);
    }

    public function updateLesson(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'video_id' => ['required', 'string', 'exists:videos,id'],
            'voice_acting_file' => ['nullable', 'string', 'max:1024'],
        ]);

        $voicePath = isset($validated['voice_acting_file'])
            ? trim((string) $validated['voice_acting_file'])
            : null;
        if ($voicePath === '') {
            $voicePath = null;
        }

        DB::transaction(function () use ($lesson, $validated, $voicePath): void {
            $lesson->update([
                'name' => $validated['name'],
                'video_id' => $validated['video_id'],
            ]);

            $video = Video::query()->find($validated['video_id']);
            if ($video !== null) {
                $video->voice_acting_file = $voicePath;
                $video->save();
            }
        });

        $lesson->refresh();
        $lesson->load('video');

        return response()->json([
            'message' => 'Đã lưu bài học.',
            'lesson' => $this->formatLesson($lesson, includeVideo: true),
        ]);
    }

    public function updateLessonVideo(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $validated = $request->validate([
            'video_id' => ['required', 'string', 'exists:videos,id'],
        ]);

        $lesson->update(['video_id' => $validated['video_id']]);
        $lesson->load('video:id,name,file_path');

        return response()->json([
            'message' => 'Đã cập nhật video.',
            'lesson' => $this->formatLesson($lesson, includeVideo: true),
        ]);
    }

    public function updateLessonName(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $lesson->update(['name' => $validated['name']]);

        return response()->json([
            'message' => 'Đã lưu tên bài học.',
            'lesson' => $this->formatLesson($lesson->fresh(), includeVideo: true),
        ]);
    }

    public function destroyLesson(Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $lesson->delete();

        return response()->json(['message' => 'Đã xóa bài học.']);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatCourse(Course $course): array
    {
        return [
            'id' => $course->id,
            'slug' => $course->slug,
            'name' => $course->name,
            'description' => $course->description,
            'image' => $course->image,
            'image_url' => $course->image_url,
            'level' => $course->level,
            'is_draft' => (bool) $course->is_draft,
            'order_by' => (int) ($course->order_by ?? 0),
            'seo_tittle' => $course->seo_tittle,
            'seo_description' => $course->seo_description,
            'price' => $course->price,
            'tag_ids' => $course->tags->pluck('id')->values(),
            'category_ids' => $course->categories->pluck('id')->values(),
            'image_can_convert_to_webp' => $this->courseImageService->canConvertToWebp($course->image),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatLesson(Lesson $lesson, bool $includeVideo = true): array
    {
        $data = [
            'id' => $lesson->id,
            'name' => $lesson->name,
            'order_number' => (int) $lesson->order_number,
            'seo_tittle' => $lesson->seo_tittle,
            'seo_description' => $lesson->seo_description,
            'video_id' => $lesson->video_id,
        ];

        if ($includeVideo) {
            $video = $lesson->video;
            $data['video'] = $video ? $this->formatVideo($video) : null;
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatVideo(Video $video): array
    {
        return [
            'id' => $video->id,
            'name' => $video->name,
            'file_path' => $video->file_path,
            'voice_acting_file' => $video->voice_acting_file,
            'public_url' => $video->public_url,
            'stream_url' => $video->stream_url,
            'playback_url' => $video->stream_url ?: $video->public_url,
            'voice_acting_stream_url' => $video->voice_acting_stream_url,
            'voice_acting_public_url' => $video->voice_acting_public_url,
            'voice_acting_playback_url' => $video->voice_acting_stream_url
                ?: $video->voice_acting_public_url,
        ];
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function levelOptions(): array
    {
        return [
            ['value' => 'easy', 'label' => 'Easy'],
            ['value' => 'medium', 'label' => 'Medium'],
            ['value' => 'hard', 'label' => 'Hard'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function storyValidationRules(?string $courseId = null): array
    {
        $slugRule = ['required', 'string', 'max:255'];
        if ($courseId !== null) {
            $slugRule[] = Rule::unique('courses', 'slug')->ignore($courseId);
        } else {
            $slugRule[] = Rule::unique('courses', 'slug');
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => $slugRule,
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'level' => ['required', 'string', 'in:easy,medium,hard'],
            'is_draft' => ['required', 'boolean'],
            'order_by' => ['nullable', 'integer', 'min:0'],
            'seo_tittle' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['string', 'exists:tags,id'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
        ];
    }

    private function storeStoryImage(string $base64Image, ?string $oldPath = null): string
    {
        $payload = $this->webpConverter->fromBase64DataUri($base64Image);
        $filename = uniqid().'_'.time().'.'.$payload['extension'];
        $path = 'courses/'.$filename;
        Storage::disk('public')->put($path, $payload['content']);

        $this->deleteStoredImageIfLocal($oldPath);

        return $path;
    }

    private function deleteStoredImageIfLocal(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        if (
            str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, 'Stories/')
        ) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
