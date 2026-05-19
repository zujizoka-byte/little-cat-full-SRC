<?php

namespace App\Console\Commands\QuizzeLittlefox;

use App\Models\Lesson;
use App\Models\Narration;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\VideoStep;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class SeedQuizImageSelectionCommand extends Command
{
    protected $signature = 'quiz:littlefox:seed-image-selection
                            {--lesson-id= : Seed a single lesson id}
                            {--course-id= : Seed lessons in a specific course id}
                            {--limit= : Limit number of lessons to process}
                            {--questions-limit= : Limit number of generated questions per lesson}
                            {--min-words=3 : Minimum number of words required (0 to skip check)}
                            {--force : Regenerate questions if quiz already has questions}
                            {--dry-run : Preview output without writing data}';

    protected $description = 'Create Littlefox image_selection quizzes/questions from video_steps';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $minWords = max(0, (int) $this->option('min-words'));
        $questionLimit = $this->option('questions-limit') !== null
            ? max(1, (int) $this->option('questions-limit'))
            : null;

        $lessons = $this->buildLessonQuery()
            ->with('course', 'quiz')
            ->get();

        if ($lessons->isEmpty()) {
            $this->warn('No lessons matched the given filters.');

            return self::SUCCESS;
        }

        $this->info('Found '.$lessons->count().' lessons to process.');

        $summary = [
            'processed' => 0,
            'skipped' => 0,
            'created_quizzes' => 0,
            'created_questions' => 0,
        ];

        foreach ($lessons as $lesson) {
            $this->line('');
            $this->line('Lesson: '.$lesson->id.' | '.$lesson->name);

            $steps = VideoStep::query()
                ->where('video_id', $lesson->video_id)
                ->orderBy('step')
                ->get();

            $this->info('Total video steps: '.$steps->count());

            $validSteps = $this->prepareValidSteps($steps, $minWords);

            $this->info('Valid steps after filtering: '.$validSteps->count());
            $this->info('Filtered out: '.($steps->count() - $validSteps->count()).' steps');

            if ($validSteps->count() < 2) {
                $summary['skipped']++;
                $this->warn('Skipped: not enough usable video steps.');
                continue;
            }

            if ($questionLimit !== null) {
                $validSteps = $validSteps->take($questionLimit)->values();
            }

            $quizTitle = $lesson->course->name.' - '.$lesson->name;
            $sharedType = 'littlefox';
            $questionType = 'image_selection';

            // Both seeders share one quiz per lesson
            $quiz = $lesson->quiz_id ? $lesson->quiz : null;

            if (! $quiz) {
                $quiz = Quiz::query()->where('title', $quizTitle)->where('type', $sharedType)->first();
            }

            if (! $quiz && ! $dryRun) {
                $quiz = Quiz::query()->create([
                    'title' => $quizTitle,
                    'type' => $sharedType,
                    'description' => 'Auto-generated from video_steps for Littlefox lessons.',
                    'difficulty' => 1,
                    'total_questions' => 0,
                    'is_active' => true,
                ]);
                $summary['created_quizzes']++;
            }

            if (! $quiz) {
                $this->info('Dry-run: would create quiz "'.$quizTitle.'".');
                $summary['processed']++;
                $summary['created_questions'] += $validSteps->count();
                continue;
            }

            if (! $dryRun && ! $lesson->quiz_id) {
                $lesson->quiz_id = $quiz->id;
                $lesson->save();
            }

            // Check only this question type, not all questions in the quiz
            if (! $force && $quiz->questions()->where('question_type', $questionType)->exists()) {
                $summary['skipped']++;
                $this->warn('Skipped: quiz already has '.$questionType.' questions (use --force to regenerate).');
                continue;
            }

            DB::transaction(function () use ($dryRun, $force, $quiz, $steps, $validSteps, $questionType, &$summary) {
                if ($dryRun) {
                    return;
                }

                if ($force) {
                    // Only delete this question type, preserve other types
                    $quiz->questions()->where('question_type', $questionType)->delete();
                }

                $createdCount = 0;

                foreach ($validSteps as $index => $correctStep) {
                    // Use the full original $steps collection to pick distractors
                    $distractor = $this->pickDistractorStep($steps, $correctStep);
                    if (! $distractor) {
                        continue;
                    }

                    $questionText = $this->normalizeStepContent((string) $correctStep->content);
                    if ($questionText === '') {
                        continue;
                    }

                    $correctOptionId = 'step_'.$correctStep->id;
                    $wrongOptionId = 'step_'.$distractor->id;

                    // Calculate midpoint for the distractor to get a better frame
                    $distractorStart = $this->timeToSeconds($distractor->start_time);
                    $distractorEnd = $this->timeToSeconds($distractor->end_time);
                    $midpointSeconds = ($distractorStart + $distractorEnd) / 2;
                    $midpointTime = $this->secondsToTime($midpointSeconds);

                    $options = [
                        [
                            'id' => $correctOptionId,
                            'video_id' => $correctStep->video_id,
                            'start_time' => $correctStep->start_time,
                            'end_time' => $correctStep->end_time,
                        ],
                        [
                            'id' => $wrongOptionId,
                            'video_id' => $distractor->video_id,
                            'start_time' => $midpointTime, // Using midpoint for distractor
                            'end_time' => $distractor->end_time,
                        ],
                    ];

                    shuffle($options);

                    $question = Question::query()->create([
                        'quiz_id' => $quiz->id,
                        'subject_id' => $quiz->subject_id,
                        'grade_level' => $quiz->grade_level,
                        'question_type' => 'image_selection',
                        'question_text' => 'Listen and choose the correct picture',
                        'content_type' => 'text',
                        'level' => 'easy',
                        'points' => 1,
                        'order_index' => $index + 1,
                        'question_data' => [
                            'type' => 'image_selection',
                            'video_id' => $correctStep->video_id,
                            'options' => $options,
                        ],
                        'correct_answer' => [
                            'correct_ids' => [$correctOptionId],
                        ],
                    ]);

                    $narration = Narration::query()->firstOrCreate(
                        ['text' => $questionText],
                        [
                            'narration_path' => '',
                            'speech_marks' => [],
                            'created_by_user_id' => null,
                            'updated_by_user_id' => null,
                        ]
                    );

                    $question->narrations()->syncWithoutDetaching([$narration->id]);

                    $createdCount++;
                }

                // total_questions reflects all question types in the shared quiz
                $quiz->total_questions = $quiz->questions()->count();
                $quiz->save();

                $summary['created_questions'] += $createdCount;
            });

            if ($dryRun) {
                $summary['created_questions'] += $validSteps->count();
                $this->info('Dry-run: would generate '.$validSteps->count().' questions for quiz '.$quizTitle.'.');
            } else {
                $this->info('Generated questions for quiz '.$quizTitle.'.');
            }

            $summary['processed']++;
        }

        $this->line('');
        $this->info('Done.');
        $this->table(['processed', 'skipped', 'created_quizzes', 'created_questions'], [[$summary['processed'], $summary['skipped'], $summary['created_quizzes'], $summary['created_questions']]]);

        return self::SUCCESS;
    }

    private function buildLessonQuery()
    {
        $query = Lesson::query()->whereNotNull('video_id');

        $lessonId = $this->option('lesson-id');

        if ($lessonId) {
            $query->where('id', $lessonId);
        }

        $courseId = $this->option('course-id');
        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        $limit = $this->option('limit');
        if ($limit !== null) {
            $query->limit(max(1, (int) $limit));
        }

        return $query->orderBy('order_number')->orderBy('created_at');
    }

    private function isUsableStep(VideoStep $step): bool
    {
        $content = $this->normalizeStepContent((string) $step->content);
        if ($content === '') {
            return false;
        }

        if (mb_strlen($content) < 3) {
            return false;
        }

        if (! (bool) preg_match('/[A-Za-z]/', $content)) {
            return false;
        }

        if ($this->isNoiseInterjection($content)) {
            return false;
        }

        // Keep only texts with at least 3 words after removing .,!? and comma.
        return $this->hasAtLeastThreeWords($content);
    }

    private function prepareValidSteps(EloquentCollection $steps, int $minWords = 3): EloquentCollection
    {
        $seenKeys = [];
        $filterStats = [
            'empty_after_normalize' => 0,
            'too_short' => 0,
            'no_english' => 0,
            'noise_interjection' => 0,
            'less_than_three_words' => 0,
            'duplicate' => 0,
        ];

        $normalized = $steps
            ->map(function (VideoStep $step) {
                $step->content = $this->normalizeStepContent((string) $step->content);
                return $step;
            })
            ->values();

        $filtered = $normalized
            ->filter(function (VideoStep $step) use (&$filterStats, $minWords) {
                $content = (string) $step->content;
                
                if ($content === '') {
                    $filterStats['empty_after_normalize']++;
                    return false;
                }

                if (mb_strlen($content) < 3) {
                    $filterStats['too_short']++;
                    return false;
                }

                if (! (bool) preg_match('/[A-Za-z]/', $content)) {
                    $filterStats['no_english']++;
                    return false;
                }

                if ($this->isNoiseInterjection($content)) {
                    $filterStats['noise_interjection']++;
                    return false;
                }

                if ($minWords > 0 && ! $this->hasAtLeastNWords($content, $minWords)) {
                    $filterStats['less_than_three_words']++;
                    return false;
                }

                return true;
            })
            ->reject(function (VideoStep $step) use (&$filterStats, &$seenKeys) {
                $dedupKey = $this->buildDedupKey((string) $step->content);
                if ($dedupKey === '') {
                    $filterStats['duplicate']++;
                    return true;
                }

                if (isset($seenKeys[$dedupKey])) {
                    $filterStats['duplicate']++;
                    return true;
                }

                $seenKeys[$dedupKey] = true;

                return false;
            })
            ->values();

        // Log filter stats
        $totalFiltered = array_sum($filterStats);
        if ($totalFiltered > 0) {
            $this->line('  <fg=yellow>Filter breakdown:</>');
            if ($filterStats['empty_after_normalize'] > 0) {
                $this->line('    • Empty after normalize: '.$filterStats['empty_after_normalize']);
            }
            if ($filterStats['too_short'] > 0) {
                $this->line('    • Too short: '.$filterStats['too_short']);
            }
            if ($filterStats['no_english'] > 0) {
                $this->line('    • No English: '.$filterStats['no_english']);
            }
            if ($filterStats['noise_interjection'] > 0) {
                $this->line('    • Noise/Interjections: '.$filterStats['noise_interjection']);
            }
            if ($filterStats['less_than_three_words'] > 0) {
                $this->line('    • Less than 3 words: '.$filterStats['less_than_three_words']);
            }
            if ($filterStats['duplicate'] > 0) {
                $this->line('    • Duplicates: '.$filterStats['duplicate']);
            }
        }

        return $filtered;
    }

    private function normalizeStepContent(string $content): string
    {
        // Normalize some common smart quotes before de-dup/filter checks.
        $content = str_replace(["\xE2\x80\x98", "\xE2\x80\x99", "\xE2\x80\x9C", "\xE2\x80\x9D"], ["'", "'", '"', '"'], $content);
        $content = preg_replace('/\s+/u', ' ', $content);

        return trim((string) $content);
    }

    private function hasAtLeastThreeWords(string $content): bool
    {
        return $this->hasAtLeastNWords($content, 3);
    }

    private function hasAtLeastNWords(string $content, int $minWords): bool
    {
        $withoutPunctuation = preg_replace('/[.,!?]+/u', ' ', $content);
        $withoutPunctuation = trim((string) preg_replace('/\s+/u', ' ', $withoutPunctuation));

        if ($withoutPunctuation === '') {
            return false;
        }

        $words = preg_split('/\s+/u', $withoutPunctuation, -1, PREG_SPLIT_NO_EMPTY);

        return is_array($words) && count($words) >= $minWords;
    }

    private function isNoiseInterjection(string $content): bool
    {
        $normalized = mb_strtolower($content);
        $normalized = preg_replace('/[^\p{L}\p{N}\s\']+/u', ' ', $normalized);
        $normalized = trim((string) preg_replace('/\s+/u', ' ', $normalized));

        if ($normalized === '') {
            return true;
        }

        $noiseWords = [
            'ouch',
            'yeah',
            'yea',
            'yep',
            'yup',
            'uhm',
            'umm',
            'um',
            'uh',
            'hmm',
            'hm',
            'ah',
            'oh',
            'wow',
            'oops',
            'nope',
            'ok',
            'okay',
        ];

        if (in_array($normalized, $noiseWords, true)) {
            return true;
        }

        $noisePhrases = [
            'uh oh',
            'oh no',
            'oh my',
            'oh wow',
            'uh uh',
            'mm hmm',
            'oh oh',
            'Uh oh! Ouch!'
        ];

        if (in_array($normalized, $noisePhrases, true)) {
            return true;
        }

        if ((bool) preg_match('/^(u+h+|u+m+|h+m+|a+h+|o+h+|m+m+)$/u', $normalized)) {
            return true;
        }

        return false;
    }

    private function buildDedupKey(string $content): string
    {
        $key = mb_strtolower($this->normalizeStepContent($content));
        $key = trim((string) preg_replace('/\s+/u', ' ', $key));

        return $key;
    }

    private function pickDistractorStep(EloquentCollection $steps, VideoStep $correctStep): ?VideoStep
    {
        // Now using all steps from the video
        $farCandidates = $steps->filter(function (VideoStep $step) use ($correctStep) {
            return $step->id !== $correctStep->id
                && abs(((int) $step->step) - ((int) $correctStep->step)) >= 3;
        });

        if ($farCandidates->isNotEmpty()) {
            return $farCandidates->random();
        }

        $fallback = $steps->first(function (VideoStep $step) use ($correctStep) {
            return $step->id !== $correctStep->id;
        });

        return $fallback instanceof VideoStep ? $fallback : null;
    }

    private function timeToSeconds(string $timeStr): float
    {
        $parts = explode(':', $timeStr);
        $seconds = 0.0;
        if (count($parts) === 3) {
            $seconds += (int)$parts[0] * 3600;
            $seconds += (int)$parts[1] * 60;
            $seconds += (float)$parts[2];
        } elseif (count($parts) === 2) {
            $seconds += (int)$parts[0] * 60;
            $seconds += (float)$parts[1];
        } else {
            $seconds = (float)$timeStr;
        }

        return $seconds;
    }

    private function secondsToTime(float $seconds): string
    {
        $h = floor($seconds / 3600);
        $m = floor(($seconds - $h * 3600) / 60);
        $s = $seconds - ($h * 3600 + $m * 60);

        return sprintf('%02d:%02d:%06.3f', $h, $m, $s);
    }
}
