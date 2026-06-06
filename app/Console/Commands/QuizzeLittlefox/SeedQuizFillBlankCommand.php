<?php

namespace App\Console\Commands\QuizzeLittlefox;

use App\Models\Lesson;
use App\Models\Narration;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\VideoStep;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class SeedQuizFillBlankCommand extends Command
{
    protected $signature = 'quiz:littlefox:seed-fill-blank
                            {--lesson-id= : Seed a single lesson id}
                            {--course-id= : Seed lessons in a specific course id}
                            {--limit= : Limit number of lessons to process}
                            {--questions-limit= : Limit number of generated questions per lesson}
                            {--force : Regenerate questions if quiz already has questions}
                            {--dry-run : Preview output without writing data}';

    protected $description = 'Create Littlefox fill_blank quizzes/questions from video_steps';

    private const OPTION_COUNT = 4;

    private const GENERIC_INSTRUCTION = 'Listen and choose the missing word';

    private const NOISE_WORDS = [
        'ouch', 'yeah', 'yea', 'yep', 'yup', 'uhm', 'umm', 'um', 'uh', 'hmm', 'hm',
        'ah', 'oh', 'wow', 'oops', 'nope', 'ok', 'okay', 'Uh oh! Ouch!',
    ];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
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

            $optionPool = $this->prepareOptionPoolSteps($steps);
            $correctSteps = $this->prepareCorrectSteps($steps);
            $lessonWords = $this->collectLessonWords($optionPool);

            $this->info('Correct-step candidates (ignore_quiz=false): '.$correctSteps->count());
            $this->info('Distinct lesson words for options: '.count($lessonWords));

            if ($correctSteps->isEmpty()) {
                $summary['skipped']++;
                $this->warn('Skipped: no usable correct steps with ignore_quiz=false.');
                continue;
            }

            if (count($lessonWords) < self::OPTION_COUNT) {
                $summary['skipped']++;
                $this->warn('Skipped: need at least '.self::OPTION_COUNT.' distinct words from lesson content.');
                continue;
            }

            if ($questionLimit !== null) {
                $correctSteps = $correctSteps->take($questionLimit)->values();
            }

            $quizTitle = $lesson->course->name.' - '.$lesson->name;
            $sharedType = 'littlefox';
            $questionType = 'fill_blank';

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
                $summary['created_questions'] += $correctSteps->count();
                continue;
            }

            if (! $dryRun && ! $lesson->quiz_id) {
                $lesson->quiz_id = $quiz->id;
                $lesson->save();
            }

            if (! $force && $quiz->questions()->where('question_type', $questionType)->exists()) {
                $summary['skipped']++;
                $this->warn('Skipped: quiz already has '.$questionType.' questions (use --force to regenerate).');
                continue;
            }

            DB::transaction(function () use ($dryRun, $force, $quiz, $correctSteps, $lessonWords, $questionType, &$summary) {
                if ($dryRun) {
                    return;
                }

                if ($force) {
                    $quiz->questions()->where('question_type', $questionType)->delete();
                }

                $createdCount = 0;

                foreach ($correctSteps as $index => $correctStep) {
                    $sentence = (string) $correctStep->content;
                    $words = $this->extractWords($sentence);

                    if (count($words) < 3) {
                        continue;
                    }

                    $blankIndex = $this->pickBlankWordIndex($words);
                    if ($blankIndex === null) {
                        continue;
                    }

                    $correctWord = $words[$blankIndex];
                    $distractorWords = $this->pickDistractorWords($lessonWords, $correctWord, self::OPTION_COUNT - 1);

                    if (count($distractorWords) < self::OPTION_COUNT - 1) {
                        continue;
                    }

                    $blankedWords = $words;
                    $blankedWords[$blankIndex] = '___';
                    $questionText = implode(' ', $blankedWords);

                    $question = Question::query()->create([
                        'quiz_id' => $quiz->id,
                        'subject_id' => $quiz->subject_id,
                        'grade_level' => $quiz->grade_level,
                        'question_type' => $questionType,
                        'question_text' => $questionText,
                        'instruction' => self::GENERIC_INSTRUCTION,
                        'content_type' => 'text',
                        'level' => 'medium',
                        'points' => 1,
                        'order_index' => $index + 1,
                        'question_data' => [
                            'content_type' => 'sentence',
                            'correct_content' => $sentence,
                            'blank_word' => $correctWord,
                            'blank_index' => $blankIndex,
                            'video_id' => $correctStep->video_id,
                            'video_step_id' => $correctStep->id,
                            'start_time' => $correctStep->start_time,
                            'end_time' => $correctStep->end_time,
                        ],
                        'correct_answer' => [
                            'value' => $correctWord,
                        ],
                    ]);

                    $optionWords = array_merge([$correctWord], $distractorWords);
                    shuffle($optionWords);

                    foreach ($optionWords as $optionIndex => $optionWord) {
                        QuestionOption::query()->create([
                            'question_id' => $question->id,
                            'option_type' => 'text',
                            'content' => $optionWord,
                            'option_data' => null,
                            'is_correct' => $this->normalizeWord($optionWord) === $this->normalizeWord($correctWord),
                            'order_index' => $optionIndex,
                        ]);
                    }

                    $narration = Narration::query()->firstOrCreate(
                        ['text' => $sentence],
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

                $quiz->total_questions = $quiz->questions()->count();
                $quiz->save();

                $summary['created_questions'] += $createdCount;
            });

            if ($dryRun) {
                $this->info('Dry-run: would generate fill_blank questions for quiz '.$quizTitle.'.');
            } else {
                $this->info('Generated fill_blank questions for quiz '.$quizTitle.'.');
            }

            $summary['processed']++;
        }

        $this->line('');
        $this->info('Done.');
        $this->table(
            ['processed', 'skipped', 'created_quizzes', 'created_questions'],
            [[$summary['processed'], $summary['skipped'], $summary['created_quizzes'], $summary['created_questions']]]
        );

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

    private function prepareCorrectSteps(EloquentCollection $steps): EloquentCollection
    {
        return $this->prepareValidSteps(
            $steps->filter(fn (VideoStep $step) => ! (bool) $step->ignore_quiz)
        );
    }

    private function prepareOptionPoolSteps(EloquentCollection $steps): EloquentCollection
    {
        return $this->prepareValidSteps($steps);
    }

    private function prepareValidSteps(EloquentCollection $steps): EloquentCollection
    {
        $seenKeys = [];

        return $steps
            ->map(function (VideoStep $step) {
                $step->content = $this->normalizeStepContent((string) $step->content);

                return $step;
            })
            ->filter(function (VideoStep $step) {
                $content = (string) $step->content;

                if ($content === '' || mb_strlen($content) < 3) {
                    return false;
                }

                if (! (bool) preg_match('/[A-Za-z]/', $content)) {
                    return false;
                }

                if ($this->isNoiseInterjection($content)) {
                    return false;
                }

                return $this->hasAtLeastThreeWords($content);
            })
            ->reject(function (VideoStep $step) use (&$seenKeys) {
                $dedupKey = $this->buildDedupKey((string) $step->content);
                if ($dedupKey === '' || isset($seenKeys[$dedupKey])) {
                    return true;
                }

                $seenKeys[$dedupKey] = true;

                return false;
            })
            ->values();
    }

    /**
     * @return array<string, string> normalized => display word
     */
    private function collectLessonWords(EloquentCollection $steps): array
    {
        $words = [];

        foreach ($steps as $step) {
            foreach ($this->extractWords((string) $step->content) as $word) {
                $normalized = $this->normalizeWord($word);

                if ($normalized === '' || mb_strlen($normalized) < 2) {
                    continue;
                }

                if ($this->isNoiseInterjection($word)) {
                    continue;
                }

                if (! isset($words[$normalized])) {
                    $words[$normalized] = $word;
                }
            }
        }

        return $words;
    }

    /**
     * @return string[]
     */
    private function extractWords(string $sentence): array
    {
        $words = preg_split('/\s+/u', trim($sentence), -1, PREG_SPLIT_NO_EMPTY);

        return is_array($words) ? array_values($words) : [];
    }

    private function pickBlankWordIndex(array $words): ?int
    {
        $candidates = [];

        foreach ($words as $index => $word) {
            $normalized = $this->normalizeWord($word);

            if ($normalized === '' || mb_strlen($normalized) < 2) {
                continue;
            }

            if ($this->isNoiseInterjection($word)) {
                continue;
            }

            $candidates[] = $index;
        }

        if ($candidates === []) {
            return null;
        }

        return $candidates[array_rand($candidates)];
    }

    /**
     * @param  array<string, string>  $lessonWords
     * @return string[]
     */
    private function pickDistractorWords(array $lessonWords, string $correctWord, int $count): array
    {
        $correctKey = $this->normalizeWord($correctWord);
        $candidates = [];

        foreach ($lessonWords as $normalized => $displayWord) {
            if ($normalized === $correctKey) {
                continue;
            }

            $candidates[$normalized] = $displayWord;
        }

        if (count($candidates) < $count) {
            return [];
        }

        $keys = array_keys($candidates);
        shuffle($keys);

        $picked = [];
        foreach (array_slice($keys, 0, $count) as $key) {
            $picked[] = $candidates[$key];
        }

        return $picked;
    }

    private function normalizeWord(string $word): string
    {
        $normalized = mb_strtolower(trim($word));
        $normalized = preg_replace('/^[\'"“”‘’]+|[\'"“”‘’.,!?;:]+$/u', '', $normalized);

        return trim((string) $normalized);
    }

    private function normalizeStepContent(string $content): string
    {
        $content = str_replace(["\xE2\x80\x98", "\xE2\x80\x99", "\xE2\x80\x9C", "\xE2\x80\x9D"], ["'", "'", '"', '"'], $content);
        $content = preg_replace('/\s+/u', ' ', $content);

        return trim((string) $content);
    }

    private function hasAtLeastThreeWords(string $content): bool
    {
        $withoutPunctuation = preg_replace('/[.,!?]+/u', ' ', $content);
        $withoutPunctuation = trim((string) preg_replace('/\s+/u', ' ', $withoutPunctuation));

        if ($withoutPunctuation === '') {
            return false;
        }

        $words = preg_split('/\s+/u', $withoutPunctuation, -1, PREG_SPLIT_NO_EMPTY);

        return is_array($words) && count($words) >= 3;
    }

    private function isNoiseInterjection(string $content): bool
    {
        $normalized = $this->normalizeWord($content);
        $normalized = trim((string) preg_replace('/\s+/u', ' ', $normalized));

        if ($normalized === '') {
            return true;
        }

        if (in_array($normalized, self::NOISE_WORDS, true)) {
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
}
