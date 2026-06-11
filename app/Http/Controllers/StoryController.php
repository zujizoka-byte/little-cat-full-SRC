<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\StoryHistory;
use App\Models\StoryUserLessonOrder;
use App\Support\MathTrialProps;
use App\Support\VietnixLittlefoxStories;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $categoryIds = $this->parsePositiveIntList($request->query('categories'));
        $levelNums = $this->parsePositiveIntList($request->query('levels'));

        if ($categoryIds === [] && $request->filled('category')) {
            $categoryIds = [(int) $request->query('category')];
        }
        if ($levelNums === [] && $request->filled('level')) {
            $n = (int) $request->query('level');
            if ($n >= 1 && $n <= 5) {
                $levelNums = [$n];
            }
        }

        $levelTagSlugs = array_map(
            static fn (int $n) => VietnixLittlefoxStories::levelNumberToTagSlug($n),
            range(1, 5)
        );

        $normalizedCategoryIds = $this->normalizeIntListForCacheKey($categoryIds);
        $normalizedLevelNums = $this->normalizeIntListForCacheKey($levelNums);
        $indexCacheKey = sprintf(
            'stories:index:v1:categories:%s:levels:%s',
            implode(',', $normalizedCategoryIds),
            implode(',', $normalizedLevelNums)
        );

        $sharedData = Cache::remember($indexCacheKey, now()->endOfDay(), function () use ($categoryIds, $levelNums, $levelTagSlugs) {
            $coursesQuery = Course::query()
                ->select(['id', 'slug', 'name', 'description', 'image', 'price'])
                ->where('is_draft', false)
                ->withCount('lessons')
                ->with([
                    'lessons' => function ($query) {
                        $query->select(['id', 'course_id', 'order_number', 'created_at'])
                            ->orderByRaw('(order_number = 0)')
                            ->orderBy('order_number')
                            ->orderBy('created_at')
                            ->limit(1);
                    },
                    'tags' => function ($query) use ($levelTagSlugs) {
                        $query->select(['tags.id', 'tags.name', 'tags.slug'])
                            ->whereIn('tags.slug', $levelTagSlugs)
                            ->orderBy('tags.slug');
                    },
                ])
                ->orderBy('courses.order_by', 'asc');

            if ($categoryIds !== []) {
                $coursesQuery->whereHas('categories', function ($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            }

            if ($levelNums !== []) {
                $slugs = [];
                foreach ($levelNums as $n) {
                    if ($n >= 1 && $n <= 5) {
                        $slugs[] = VietnixLittlefoxStories::levelNumberToTagSlug($n);
                    }
                }
                $slugs = array_values(array_unique($slugs));
                if ($slugs !== []) {
                    $coursesQuery->whereHas('tags', function ($q) use ($slugs) {
                        $q->whereIn('tags.slug', $slugs);
                    });
                }
            }

            $courses = $coursesQuery->get();

            $courses = $courses
                ->sortBy(function (Course $course) {
                    return [
                        $this->littleFoxLevelSortKey($course),
                        -($course->created_at?->timestamp ?? 0),
                    ];
                })
                ->values();

            $storyCategories = Category::query()
                ->has('courses')
                ->orderBy('name')
                ->get(['id', 'name']);

            return [
                'courses' => $courses,
                'storyCategories' => $storyCategories,
            ];
        });

        $courses = $sharedData['courses'];
        $storyCategories = $sharedData['storyCategories'];

        return Inertia::render('Stories/Index', [
            'auth' => [
                'user' => Auth::user() ? [
                    'id' => Auth::user()->id,
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ] : null,
            ],
            'courses' => $courses,
            'storyCategories' => $storyCategories,
            'filters' => [
                'categories' => $categoryIds,
                'levels' => $levelNums,
            ],
        ]);
    }

    /**
     * 1–5 từ tag slug level-1 … level-5; không có tag → 99 (xếp cuối).
     */
    private function littleFoxLevelSortKey(Course $course): int
    {
        foreach ($course->tags ?? [] as $tag) {
            if (preg_match('/^level-([1-5])$/', (string) $tag->slug, $m)) {
                return (int) $m[1];
            }
        }

        return 99;
    }

    /**
     * @return list<int>
     */
    private function parsePositiveIntList(mixed $input): array
    {
        if ($input === null || $input === '') {
            return [];
        }

        if (is_array($input)) {
            $ints = array_map(static fn ($v) => (int) $v, $input);
        } else {
            $parts = preg_split('/\s*,\s*/', (string) $input, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $ints = array_map(static fn ($v) => (int) $v, $parts);
        }

        $ints = array_values(array_unique(array_filter($ints, static fn (int $v) => $v > 0)));

        return $ints;
    }

    /**
     * @param list<int> $values
     * @return list<int>
     */
    private function normalizeIntListForCacheKey(array $values): array
    {
        sort($values);

        return $values;
    }

    public function show(Course $course)
    {
        $showCacheKey = sprintf('stories:show:v1:course:%s', $course->getKey());
        $sharedData = Cache::remember($showCacheKey, now()->endOfDay(), function () use ($course) {
            $course->load([
                'lessons' => function ($q) {
                    $q->orderByRaw('(order_number = 0)')
                        ->orderBy('order_number')
                        ->orderBy('created_at');
                },
                'lessons.video',
                'tags',
            ]);

            $levelTagSlugs = array_map(
                static fn (int $n) => VietnixLittlefoxStories::levelNumberToTagSlug($n),
                range(1, 5)
            );

            $currentLevelSlugs = $course->tags
                ->filter(static fn ($t) => in_array((string) $t->slug, $levelTagSlugs, true))
                ->pluck('slug')
                ->unique()
                ->values()
                ->all();

            $relatedCourses = collect();
            if ($currentLevelSlugs !== []) {
                $relatedCourses = Course::query()
                    ->select(['id', 'slug', 'name', 'image', 'order_by'])
                    ->whereKeyNot($course->getKey())
                    ->whereHas('tags', static function ($q) use ($currentLevelSlugs): void {
                        $q->whereIn('tags.slug', $currentLevelSlugs);
                    })
                    ->withCount('lessons')
                    ->with([
                        'lessons' => function ($query) {
                            $query->select(['id', 'course_id', 'order_number', 'created_at'])
                                ->orderByRaw('(order_number = 0)')
                                ->orderBy('order_number')
                                ->orderBy('created_at')
                                ->limit(1);
                        },
                        'tags' => function ($query) use ($levelTagSlugs) {
                            $query->select(['tags.id', 'tags.name', 'tags.slug'])
                                ->whereIn('tags.slug', $levelTagSlugs)
                                ->orderBy('tags.slug');
                        },
                    ])
                    ->orderBy('courses.order_by', 'asc')
                    ->orderBy('courses.name')
                    ->limit(20)
                    ->get()
                    ->values();
            }

            return [
                'course' => $course,
                'relatedCourses' => $relatedCourses,
            ];
        });

        $course = $sharedData['course'];
        $relatedCourses = $sharedData['relatedCourses'];

        $this->applyUserLessonOrder($course, Auth::id());
        $this->attachStoryHistories($course);

        return Inertia::render('Stories/Show', [
            'course' => $course,
            'relatedCourses' => $relatedCourses,
        ]);
    }

    public function listening(Course $course, Lesson $lesson)
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $course->load([
            'lessons' => function ($q) {
                $q->orderByRaw('(order_number = 0)')
                    ->orderBy('order_number')
                    ->orderBy('created_at');
            },
            'lessons.video',
            'tags',
        ]);

        $lesson->load(['video.videoSteps' => function ($query) {
            $query->orderBy('step', 'asc');
        }]);

        $this->applyUserLessonOrder($course, Auth::id());
        $this->attachStoryHistories($course, $lesson);

        return Inertia::render('Stories/Listening', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }

    public function reading(Course $course, Lesson $lesson)
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $course->load([
            'lessons' => function ($q) {
                $q->orderByRaw('(order_number = 0)')
                    ->orderBy('order_number')
                    ->orderBy('created_at');
            },
            'lessons.video',
            'tags',
        ]);

        $lesson->load(['video.videoSteps' => function ($query) {
            $query->orderBy('step', 'asc');
        }]);

        $this->applyUserLessonOrder($course, Auth::id());
        $this->attachStoryHistories($course, $lesson);

        return Inertia::render('Stories/Reading', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }

    public function voiceActing(Course $course, Lesson $lesson)
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $course->load([
            'lessons' => function ($q) {
                $q->orderByRaw('(order_number = 0)')
                    ->orderBy('order_number')
                    ->orderBy('created_at');
            },
            'lessons.video',
            'tags',
        ]);

        $lesson->load('video');

        $this->applyUserLessonOrder($course, Auth::id());
        $this->attachStoryHistories($course, $lesson);

        return Inertia::render('Stories/VoiceActing', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }

    public function quiz(Course $course, Lesson $lesson)
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $course->load([
            'lessons' => function ($q) {
                $q->orderByRaw('(order_number = 0)')
                    ->orderBy('order_number')
                    ->orderBy('created_at');
            },
            'lessons.video',
            'tags',
        ]);

        $lesson->load(['video', 'quiz']);
        $quiz = $lesson->quiz;

        if ($quiz) {
            $allQuestions = Question::query()
                ->where('quiz_id', $quiz->id)
                ->whereIn('question_type', [
                    'image_selection',
                    'unscramble_word',
                    'fill_blank',
                    'multiple_choice',
                ])
                ->orderBy('order_index')
                ->orderBy('id')
                ->with(['narrations', 'options'])
                ->get();

            $quiz->setRelation('questions', $allQuestions);
        }

        $this->applyUserLessonOrder($course, Auth::id());
        $this->attachStoryHistories($course, $lesson);

        return Inertia::render('Stories/Quiz', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }

    public function math(Course $course, Lesson $lesson)
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $mathTrial = MathTrialProps::resolve();
        if ($mathTrial['isAccessMath'] && $mathTrial['mathGameSlug'] !== '') {
            return redirect()->route('maths.show', ['game' => $mathTrial['mathGameSlug']]);
        }

        $course->load([
            'lessons' => function ($q) {
                $q->orderByRaw('(order_number = 0)')
                    ->orderBy('order_number')
                    ->orderBy('created_at');
            },
            'lessons.video',
            'tags',
        ]);

        $lesson->load('video');

        $this->applyUserLessonOrder($course, Auth::id());
        $this->attachStoryHistories($course, $lesson);

        return Inertia::render('Stories/Math', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }

    public function updateLessonOrder(Request $request, Course $course): JsonResponse
    {
        $course->load([
            'lessons' => function ($q) {
                $q->orderByRaw('(order_number = 0)')
                    ->orderBy('order_number')
                    ->orderBy('created_at');
            },
        ]);

        $canonicalIds = $course->lessons
            ->map(static fn (Lesson $l) => (string) $l->getKey())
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

        $incoming = array_values(
            array_map(static fn ($id) => (string) $id, $data['lesson_ids'])
        );
        $incomingSorted = $incoming;
        sort($incomingSorted);
        $canonicalSorted = $canonicalIds;

        if ($incomingSorted !== $canonicalSorted) {
            return response()->json([
                'message' => 'Danh sách bài học không khớp khóa học.',
            ], 422);
        }

        $userId = $request->user()->id;

        DB::transaction(function () use ($userId, $course, $incoming): void {
            StoryUserLessonOrder::query()
                ->where('user_id', $userId)
                ->where('course_id', $course->id)
                ->delete();

            foreach ($incoming as $index => $lessonId) {
                StoryUserLessonOrder::query()->create([
                    'user_id' => $userId,
                    'course_id' => $course->id,
                    'lesson_id' => $lessonId,
                    'order_number' => $index + 1,
                ]);
            }
        });

        return response()->json([
            'message' => 'Đã lưu thứ tự bài học.',
        ]);
    }

    public function updateStoryHistory(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless((string) $lesson->course_id === (string) $course->id, 404);

        $data = $request->validate([
            'listening' => ['required', 'boolean'],
            'reading' => ['required', 'boolean'],
            'quiz' => ['required', 'boolean'],
            'voice_acting' => ['required', 'boolean'],
            'is_done' => ['required', 'boolean'],
        ]);

        $history = StoryHistory::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'course_id' => $course->id,
                'lesson_id' => $lesson->id,
            ],
            $data
        );

        return response()->json([
            'message' => 'Đã lưu tiến độ bài học.',
            'history' => $this->serializeStoryHistory($history),
        ]);
    }

    /**
     * Áp thứ tự lesson do user kéo thả (per user + per course), không đổi DB lessons.
     */
    private function applyUserLessonOrder(Course $course, ?int $userId): void
    {
        if ($userId === null || !$course->relationLoaded('lessons')) {
            return;
        }

        $saved = StoryUserLessonOrder::query()
            ->where('user_id', $userId)
            ->where('course_id', $course->id)
            ->orderBy('order_number')
            ->pluck('lesson_id')
            ->map(static fn ($id) => (string) $id)
            ->all();

        if ($saved === []) {
            return;
        }
        $byId = $course->lessons->keyBy(static fn (Lesson $l) => (string) $l->getKey());
        $seen = [];
        $ordered = collect();

        foreach ($saved as $id) {
            $key = (string) $id;
            if (!$byId->has($key)) {
                continue;
            }
            $ordered->push($byId->get($key));
            $seen[$key] = true;
        }

        foreach ($course->lessons as $lesson) {
            $key = (string) $lesson->getKey();
            if (!isset($seen[$key])) {
                $ordered->push($lesson);
            }
        }

        $course->setRelation('lessons', $ordered);
    }

    private function attachStoryHistories(Course $course, ?Lesson $currentLesson = null): void
    {
        $userId = Auth::id();

        if ($userId === null) {
            $this->assignStoryHistoryPayload($course->lessons, collect());
            if ($currentLesson !== null) {
                $currentLesson->setAttribute('story_history', null);
            }

            return;
        }

        $lessonIds = $course->lessons
            ->pluck('id')
            ->when(
                $currentLesson !== null && !$course->lessons->contains('id', $currentLesson->id),
                fn (Collection $ids) => $ids->push($currentLesson->id)
            )
            ->unique()
            ->values();

        $histories = StoryHistory::query()
            ->where('user_id', $userId)
            ->where('course_id', $course->id)
            ->whereIn('lesson_id', $lessonIds)
            ->get()
            ->keyBy('lesson_id');

        $this->assignStoryHistoryPayload($course->lessons, $histories);

        if ($currentLesson !== null) {
            $history = $histories->get($currentLesson->id);
            $currentLesson->setAttribute(
                'story_history',
                $history ? $this->serializeStoryHistory($history) : null
            );
        }
    }

    private function assignStoryHistoryPayload(Collection $lessons, Collection $histories): void
    {
        foreach ($lessons as $lesson) {
            $history = $histories->get($lesson->id);
            $lesson->setAttribute(
                'story_history',
                $history ? $this->serializeStoryHistory($history) : null
            );
        }
    }

    private function serializeStoryHistory(StoryHistory $history): array
    {
        return [
            'listening' => (bool) $history->listening,
            'reading' => (bool) $history->reading,
            'quiz' => (bool) $history->quiz,
            'voice_acting' => (bool) $history->voice_acting,
            'is_done' => (bool) $history->is_done,
            'started_at' => $history->started_at?->toIso8601String(),
            'done_at' => $history->done_at?->toIso8601String(),
        ];
    }
}

