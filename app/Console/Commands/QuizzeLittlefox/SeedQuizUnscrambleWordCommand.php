<?php

namespace App\Console\Commands\QuizzeLittlefox;

use App\Console\Commands\QuizzeLittlefox\Concerns\PreparesQuizVideoSteps;
use App\Models\Lesson;
use App\Models\Narration;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\VideoStep;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class SeedQuizUnscrambleWordCommand extends Command
{
    use PreparesQuizVideoSteps;

    protected $signature = 'quiz:littlefox:seed-unscramble-word
                            {--lesson-id= : Seed a single lesson id}
                            {--course-id= : Seed lessons in a specific course id}
                            {--limit= : Limit number of lessons to process}
                            {--questions-limit= : Limit number of generated questions per lesson}
                            {--force : Regenerate questions if quiz already has questions}
                            {--dry-run : Preview output without writing data}';

    protected $description = 'Create Littlefox unscramble_word quizzes/questions from video_steps';

    private const GENERIC_INSTRUCTION = 'Listen and put the words in order';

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

            $validSteps = $this->prepareQuizSteps($steps);

            $this->info('Quiz-enabled steps (ignore_quiz=false): '.$validSteps->count());

            if ($validSteps->count() < 1) {
                $summary['skipped']++;
                $this->warn('Skipped: not enough usable video steps.');
                continue;
            }

            if ($questionLimit !== null) {
                $validSteps = $validSteps->take($questionLimit)->values();
            }

            $quizTitle = $lesson->course->name.' - '.$lesson->name;
            $sharedType = 'littlefox';
            $questionType = 'unscramble_word';

            // Both seeders share one quiz per lesson
            $quiz = $lesson->quiz_id ? $lesson->quiz : null;

            if (! $quiz) {
                $quiz = Quiz::query()->where('title', $quizTitle)->where('type', $sharedType)->first();
            }

            // If quiz still doesn't exist, create one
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

            DB::transaction(function () use ($dryRun, $force, $quiz, $validSteps, $questionType, &$summary) {
                if ($dryRun) {
                    return;
                }

                if ($force) {
                    // Only delete this question type, preserve other types
                    $quiz->questions()->where('question_type', $questionType)->delete();
                }

                $createdCount = 0;

                foreach ($validSteps as $index => $step) {
                    $originalSentence = (string) $step->content;
                    
                    // Split sentence into words
                    $words = preg_split('/\s+/u', trim($originalSentence), -1, PREG_SPLIT_NO_EMPTY);
                    if (! is_array($words) || count($words) < 2) {
                        continue;
                    }

                    // Keep original punctuation from video_steps.content
                    $words = array_map(static fn ($word) => trim((string) $word), $words);
                    
                    // Filter out empty words (words that became empty after removing punctuation)
                    $words = array_filter($words);
                    $words = array_values($words);
                    
                    if (count($words) < 2) {
                        continue;
                    }

                    // Create scrambled items with unique IDs
                    $timestamp = (int) (microtime(true) * 1000);
                    $scrambledItems = [];
                    $itemIds = [];
                    
                    foreach ($words as $wordIndex => $word) {
                        $id = 'id_'.$timestamp.'_'.bin2hex(random_bytes(5));
                        $itemIds[$wordIndex] = $id;
                        
                        $scrambledItems[] = [
                            'id' => $id,
                            'content' => $word,
                            'order_index' => $wordIndex,
                        ];
                    }
                    
                    // Shuffle the items
                    shuffle($scrambledItems);

                    // Ensure shuffled order is different from original
                    $shuffledIds = array_map(fn ($item) => $item['id'], $scrambledItems);
                    if ($shuffledIds === $itemIds) {
                        shuffle($scrambledItems);
                    }

                    // Create correct answer: mapping vị trí đúng
                    // correct_order[i] = vị trí của word thứ i trong scrambledItems
                    $correctOrder = [];
                    foreach (array_keys($words) as $originalIndex) {
                        // Tìm item nào có order_index === originalIndex
                        foreach ($scrambledItems as $scrambledIndex => $item) {
                            if ($item['order_index'] === $originalIndex) {
                                $correctOrder[] = $scrambledIndex;
                                break;
                            }
                        }
                    }

                    $question = Question::query()->create([
                        'quiz_id' => $quiz->id,
                        'subject_id' => $quiz->subject_id,
                        'grade_level' => $quiz->grade_level,
                        'question_type' => 'unscramble_word',
                        'question_text' => self::GENERIC_INSTRUCTION,
                        'content_type' => 'text',
                        'level' => 'medium',
                        'points' => 1,
                        'order_index' => $index + 1,
                        'question_data' => [
                            'content_type' => 'sentence',
                            'correct_content' => $originalSentence,
                            'scrambled_items' => $scrambledItems,
                            'video_id' => $step->video_id,
                            'video_step_id' => $step->id,
                            'start_time' => $step->start_time,
                            'end_time' => $step->end_time,
                        ],
                        'correct_answer' => [
                            'correct_order' => $correctOrder,
                        ],
                    ]);

                    $narration = Narration::query()->firstOrCreate(
                        ['text' => $originalSentence],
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
                $this->info('Dry-run: would generate '.$validSteps->count().' unscramble_word questions for quiz '.$quizTitle.'.');
            } else {
                $this->info('Generated unscramble_word questions for quiz '.$quizTitle.'.');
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

}
