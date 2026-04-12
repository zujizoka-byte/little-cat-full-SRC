<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Support\VietnixLittlefoxStories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $coursesQuery = Course::query()
            ->select(['id', 'slug', 'name', 'description', 'image', 'price'])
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

    public function show(Course $course)
    {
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

        // Get 5 random unscramble_word questions with narrations
        $unscrambleQuestions = Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'unscramble_word')
            ->inRandomOrder()
            ->limit(5)
            ->with('narrations')
            ->get();

        // Get 5 random image_selection questions with narrations
        $imageSelectionQuestions = Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'image_selection')
            ->inRandomOrder()
            ->limit(5)
            ->with('narrations')
            ->get();

        // Merge and shuffle the questions
        $allQuestions = $unscrambleQuestions->merge($imageSelectionQuestions)->shuffle();

        // Set the questions relation on the quiz
        $quiz->setRelation('questions', $allQuestions);

        return Inertia::render('Stories/Quiz', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }
}

