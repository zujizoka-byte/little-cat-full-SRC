<?php

namespace App\Console\Commands\QuizzeLittlefox;

use App\Console\Commands\QuizzeLittlefox\Concerns\PreparesQuizVideoSteps;
use App\Models\Lesson;
use App\Models\Narration;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\VideoStep;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class SeedQuizMultipleChoiceCommand extends Command
{
    use PreparesQuizVideoSteps;

    protected $signature = 'quiz:littlefox:seed-multiple-choice
                            {--lesson-id= : Seed a single lesson id}
                            {--course-id= : Seed lessons in a specific course id}
                            {--limit= : Limit number of lessons to process}
                            {--questions-limit= : Limit number of generated questions per lesson}
                            {--force : Regenerate questions if quiz already has questions}
                            {--dry-run : Preview output without writing data}';

    protected $description = 'Create Littlefox multiple_choice quizzes/questions from video_steps';

    private const OPTION_COUNT = 4;

    private const GENERIC_INSTRUCTION = 'Listen and choose the correct sentence';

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

            $quizSteps = $this->prepareQuizSteps($steps);
            $correctSteps = $quizSteps;
            $optionPool = $quizSteps;

            $this->info('Quiz-enabled steps (ignore_quiz=false): '.$quizSteps->count());

            if ($correctSteps->isEmpty()) {
                $summary['skipped']++;
                $this->warn('Skipped: no usable correct steps with ignore_quiz=false.');
                continue;
            }

            if ($optionPool->count() < self::OPTION_COUNT) {
                $summary['skipped']++;
                $this->warn('Skipped: need at least '.self::OPTION_COUNT.' distinct sentences for options.');
                continue;
            }

            if ($questionLimit !== null) {
                $correctSteps = $correctSteps->take($questionLimit)->values();
            }

            $quizTitle = $lesson->course->name.' - '.$lesson->name;
            $sharedType = 'littlefox';
            $questionType = 'multiple_choice';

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
                $summary['created_questions'] += $this->countGeneratableQuestions($correctSteps, $optionPool);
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

            DB::transaction(function () use ($dryRun, $force, $quiz, $correctSteps, $optionPool, $questionType, &$summary) {
                if ($dryRun) {
                    return;
                }

                if ($force) {
                    $quiz->questions()->where('question_type', $questionType)->delete();
                }

                $createdCount = 0;

                foreach ($correctSteps as $index => $correctStep) {
                    $correctSentence = (string) $correctStep->content;
                    $distractors = $this->pickDistractorSteps($optionPool, $optionPool, $correctStep, self::OPTION_COUNT - 1);

                    if ($distractors->count() < self::OPTION_COUNT - 1) {
                        continue;
                    }

                    $question = Question::query()->create([
                        'quiz_id' => $quiz->id,
                        'subject_id' => $quiz->subject_id,
                        'grade_level' => $quiz->grade_level,
                        'question_type' => $questionType,
                        'question_text' => self::GENERIC_INSTRUCTION,
                        'content_type' => 'text',
                        'level' => 'medium',
                        'points' => 1,
                        'order_index' => $index + 1,
                        'question_data' => [
                            'content_type' => 'sentence',
                            'correct_content' => $correctSentence,
                            'video_id' => $correctStep->video_id,
                            'video_step_id' => $correctStep->id,
                            'start_time' => $correctStep->start_time,
                            'end_time' => $correctStep->end_time,
                        ],
                        'correct_answer' => [
                            'correct_ids' => [],
                        ],
                    ]);

                    $optionSteps = collect([$correctStep])->merge($distractors)->shuffle()->values();
                    $correctOptionId = null;

                    foreach ($optionSteps as $optionIndex => $optionStep) {
                        $isCorrect = $optionStep->id === $correctStep->id;
                        $option = QuestionOption::query()->create([
                            'question_id' => $question->id,
                            'option_type' => 'text',
                            'content' => (string) $optionStep->content,
                            'option_data' => [
                                'video_step_id' => $optionStep->id,
                            ],
                            'is_correct' => $isCorrect,
                            'order_index' => $optionIndex,
                        ]);

                        if ($isCorrect) {
                            $correctOptionId = $option->id;
                        }
                    }

                    if ($correctOptionId === null) {
                        $question->delete();
                        continue;
                    }

                    $question->update([
                        'correct_answer' => [
                            'correct_ids' => [$correctOptionId],
                        ],
                    ]);

                    $narration = Narration::query()->firstOrCreate(
                        ['text' => $correctSentence],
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
                $wouldCreate = $this->countGeneratableQuestions($correctSteps, $optionPool);
                $summary['created_questions'] += $wouldCreate;
                $this->info('Dry-run: would generate '.$wouldCreate.' multiple_choice questions for quiz '.$quizTitle.'.');
            } else {
                $this->info('Generated multiple_choice questions for quiz '.$quizTitle.'.');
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

    private function countGeneratableQuestions(
        EloquentCollection $correctSteps,
        EloquentCollection $optionPool
    ): int {
        if ($optionPool->count() < self::OPTION_COUNT) {
            return 0;
        }

        return $correctSteps->count();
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

    private function pickDistractorSteps(
        EloquentCollection $allSteps,
        EloquentCollection $optionPool,
        VideoStep $correctStep,
        int $count
    ): EloquentCollection {
        $correctKey = $this->buildDedupKey((string) $correctStep->content);

        $candidates = $optionPool
            ->filter(function (VideoStep $step) use ($correctStep, $correctKey) {
                if ($step->id === $correctStep->id) {
                    return false;
                }

                return $this->buildDedupKey((string) $step->content) !== $correctKey;
            })
            ->values();

        if ($candidates->count() < $count) {
            return new EloquentCollection();
        }

        $farCandidates = $candidates->filter(function (VideoStep $step) use ($correctStep) {
            return abs(((int) $step->step) - ((int) $correctStep->step)) >= 3;
        });

        $picked = new EloquentCollection();
        $usedKeys = [];

        $orderedCandidates = $farCandidates->isNotEmpty()
            ? $farCandidates->shuffle()->concat($candidates->shuffle())
            : $candidates->shuffle();

        foreach ($orderedCandidates as $candidate) {
            $key = $this->buildDedupKey((string) $candidate->content);
            if ($key === '' || isset($usedKeys[$key])) {
                continue;
            }

            $picked->push($candidate);
            $usedKeys[$key] = true;

            if ($picked->count() >= $count) {
                break;
            }
        }

        return new EloquentCollection($picked->values()->all());
    }

}
