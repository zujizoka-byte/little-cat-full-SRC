<?php

namespace Database\Seeders;

use App\Models\Narration;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Topic;
use App\Services\Games\MathQuestionTtsService;
use Database\Seeders\Support\MathReadingQuestionBankParser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Throwable;

class MathReadingComprehensionSeeder extends Seeder
{
    /** Override before run(), or set MATH_READING_SUBJECT_ID in .env */
    public ?int $subjectId = null;

    /** Override before run(), or set MATH_READING_TOPIC_ID in .env (topics.id is a ULID string) */
    public ?string $topicId = null;

    public function run(): void
    {
        $subject = $this->resolveSubject();
        if ($subject === null) {
            return;
        }

        $topic = $this->resolveTopic();
        if ($topic === null) {
            return;
        }

        $skipTts = filter_var(
            env('SKIP_MATH_TTS', false),
            FILTER_VALIDATE_BOOL
        );

        /** @var MathQuestionTtsService|null $tts */
        $tts = null;
        if (! $skipTts) {
            $tts = app(MathQuestionTtsService::class);
            if (! $tts->isConfigured()) {
                $this->command->warn(
                    'Google TTS is not configured — seeding questions without MP3. '
                    .'Set GOOGLE_TTS_SERVICE_ACCOUNT_JSON or SKIP_MATH_TTS=1.'
                );
                $tts = null;
            }
        } else {
            $this->command->warn('SKIP_MATH_TTS=1 — questions will be created without audio.');
        }

        if ($tts !== null) {
            $this->command->warn(
                'Generating TTS for ~900 questions may take a long time. '
                .'Use SKIP_MATH_TTS=1 for a faster import.'
            );
        }

        DB::transaction(function () use ($subject, $topic, $tts) {
            $quiz = Quiz::query()->updateOrCreate(
                [
                    'topic_id' => $topic->id,
                    'type' => 'math_reading',
                ],
                [
                    'title' => 'Math Little Cat — Toán đọc hiểu',
                    'description' => 'Reading comprehension math word problems for Math Little Cat (rd1–rd9).',
                    'subject_id' => $subject->id,
                    'grade_level' => null,
                    'difficulty' => 1,
                    'time_limit' => null,
                    'is_active' => true,
                ]
            );

            $this->purgeExistingQuestions($quiz);

            $orderIndex = 1;
            $ttsOk = 0;
            $ttsFail = 0;

            foreach (MathReadingQuestionBankParser::LEVEL_KEYS as $levelKey) {
                try {
                    $gradeLevel = MathReadingQuestionBankParser::gradeLevelFor($levelKey);
                    $items = MathReadingQuestionBankParser::itemsForLevel($levelKey);
                } catch (InvalidArgumentException $e) {
                    $this->command->error("Skipping {$levelKey}: ".$e->getMessage());

                    continue;
                } catch (Throwable $e) {
                    $this->command->error("Skipping {$levelKey}: ".$e->getMessage());

                    continue;
                }

                foreach ($items as $item) {
                    $questionData = array_merge(
                        $item['question_data'],
                        [
                            'source' => 'math_little_cat',
                            'game_level_key' => $levelKey,
                            'category' => 'reading_comprehension',
                            'sequence' => (int) ($item['question_data']['bank_id'] ?? $orderIndex),
                        ]
                    );

                    $audioUrl = null;
                    if ($tts !== null) {
                        try {
                            $audio = $tts->synthesizeEnglishStem($item['question_text']);
                            $audioUrl = $audio['audio_url'];
                            $ttsOk++;
                            usleep(250_000);
                        } catch (Throwable $e) {
                            $ttsFail++;
                            $this->command->warn(
                                "TTS failed for {$levelKey} #{$questionData['bank_id']}: ".$e->getMessage()
                            );
                        }
                    }

                    $question = Question::query()->create([
                        'quiz_id' => $quiz->id,
                        'subject_id' => $subject->id,
                        'grade_level' => $gradeLevel,
                        'question_text' => $item['question_text'],
                        'instruction' => $item['instruction'],
                        'question_audio' => $audioUrl,
                        'question_type' => 'multiple_choice',
                        'content_type' => 'text',
                        'level' => in_array($levelKey, ['rd1', 'rd2', 'rd3'], true) ? 'easy' : 'medium',
                        'points' => 1,
                        'order_index' => $orderIndex,
                        'question_data' => $questionData,
                        'correct_answer' => $item['correct_answer'],
                    ]);

                    $this->createOptions($question, $item['options'], $item['correct_answer']['value']);

                    if ($audioUrl) {
                        $this->attachNarration($question, $item['question_text'], $audioUrl);
                    }

                    $orderIndex++;
                }

                $this->command->info('Seeded '.count($items)." questions for {$levelKey} (grade_level: {$gradeLevel}).");
            }

            $quiz->update(['total_questions' => $quiz->questions()->count()]);

            $this->command->info(
                "Quiz #{$quiz->id} (subject_id: {$subject->id}, topic_id: {$topic->id}) — "
                .($orderIndex - 1).' questions.'
            );

            if ($tts !== null) {
                $this->command->info("TTS: {$ttsOk} succeeded, {$ttsFail} failed.");
            }
        });
    }

    private function resolveSubject(): ?Subject
    {
        $id = $this->subjectId ?? (int) env('MATH_READING_SUBJECT_ID', 0);
        if ($id <= 0) {
            $this->command->error(
                'Subject ID required. Set public $subjectId on the seeder or MATH_READING_SUBJECT_ID in .env.'
            );

            return null;
        }

        $subject = Subject::query()->find($id);
        if ($subject === null) {
            $this->command->error("Subject #{$id} not found.");

            return null;
        }

        return $subject;
    }

    private function resolveTopic(): ?Topic
    {
        $id = trim((string) ($this->topicId ?? env('MATH_READING_TOPIC_ID', '')));
        if ($id === '') {
            $slug = trim((string) env('MATH_READING_TOPIC_SLUG', ''));
            if ($slug !== '') {
                $topic = Topic::query()->where('slug', $slug)->first();
                if ($topic !== null) {
                    return $topic;
                }

                $this->command->error("Topic slug \"{$slug}\" not found.");

                return null;
            }

            $this->command->error(
                'Topic ID required. Set MATH_READING_TOPIC_ID (full ULID) or MATH_READING_TOPIC_SLUG in .env, or public $topicId on the seeder.'
            );

            return null;
        }

        $topic = Topic::query()->find($id);
        if ($topic === null) {
            $this->command->error(
                "Topic \"{$id}\" not found. topics.id is a ULID string — copy the full id from admin/DB, do not use a row number."
            );

            return null;
        }

        return $topic;
    }

    private function purgeExistingQuestions(Quiz $quiz): void
    {
        $questionIds = Question::query()
            ->where('quiz_id', $quiz->id)
            ->pluck('id');

        if ($questionIds->isEmpty()) {
            return;
        }

        QuestionOption::query()->whereIn('question_id', $questionIds)->delete();
        Question::query()->whereIn('id', $questionIds)->forceDelete();
    }

    /** @param  array<int, string>  $options */
    private function createOptions(Question $question, array $options, string $correctValue): void
    {
        foreach (array_values($options) as $index => $option) {
            QuestionOption::query()->create([
                'question_id' => $question->id,
                'option_type' => 'text',
                'content' => $option,
                'is_correct' => $option === $correctValue,
                'order_index' => $index + 1,
                'option_data' => [
                    'type' => 'text',
                    'value' => $option,
                ],
            ]);
        }
    }

    private function attachNarration(Question $question, string $text, string $audioUrl): void
    {
        $narration = Narration::query()->updateOrCreate(
            ['text' => $text],
            [
                'narration_path' => $audioUrl,
                'speech_marks' => [],
                'created_by_user_id' => null,
                'updated_by_user_id' => null,
            ]
        );

        if ($narration->narration_path !== $audioUrl) {
            $narration->update(['narration_path' => $audioUrl]);
        }

        $question->narrations()->syncWithoutDetaching([$narration->id]);
    }
}
