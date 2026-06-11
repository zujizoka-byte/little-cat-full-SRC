<?php

namespace App\Console\Commands\QuizzeLittlefox;

use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class AddTimeOfFrameQuizToImageSelectionCommand extends Command
{
    private const QUESTION_TYPE = 'image_selection';

    private const QUIZ_TYPE = 'littlefox';

    protected $signature = 'quiz:littlefox:add-time-of-frame-quiz
                            {--question-id= : Process a single question id}
                            {--quiz-id= : Process questions in a quiz id}
                            {--lesson-id= : Process questions for a lesson quiz}
                            {--limit= : Limit number of questions}
                            {--force : Overwrite existing time_of_frame_quiz values}
                            {--dry-run : Preview without writing to database}';

    protected $description = 'Add time_of_frame_quiz to littlefox image_selection options from question_data.options.start_time';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        $questions = $this->buildQuestionQuery()->get();

        if ($questions->isEmpty()) {
            $this->warn('No '.self::QUESTION_TYPE.' questions found for '.self::QUIZ_TYPE.' quizzes.');

            return self::SUCCESS;
        }

        $this->info(
            'Found '.$questions->count().' '
            .self::QUESTION_TYPE.' questions in '.self::QUIZ_TYPE.' quizzes to process.'
        );

        $summary = [
            'questions_updated' => 0,
            'options_updated' => 0,
            'options_skipped' => 0,
            'options_failed' => 0,
        ];

        foreach ($questions as $question) {
            if ($question->question_type !== self::QUESTION_TYPE) {
                $this->warn('Question #'.$question->id.': skipped (not '.self::QUESTION_TYPE.').');
                continue;
            }

            $questionData = $question->question_data ?? [];
            $options = $questionData['options'] ?? [];

            if (! is_array($options) || $options === []) {
                $this->warn('Question #'.$question->id.': no options.');
                continue;
            }

            $changed = false;

            foreach ($options as $index => $option) {
                if (! is_array($option)) {
                    $summary['options_failed']++;
                    continue;
                }

                $optionId = (string) ($option['id'] ?? '');

                if (! $force && ! empty($option['time_of_frame_quiz'])) {
                    $summary['options_skipped']++;
                    continue;
                }

                $frameTime = trim((string) ($option['start_time'] ?? ''));
                if ($frameTime === '') {
                    $summary['options_failed']++;
                    $this->warn('Question #'.$question->id.' option '.$optionId.': missing start_time.');
                    continue;
                }

                $options[$index]['time_of_frame_quiz'] = $frameTime;
                $changed = true;
                $summary['options_updated']++;
            }

            if (! $changed) {
                continue;
            }

            $questionData['options'] = $options;

            if ($dryRun) {
                $this->line('Dry-run: would update question #'.$question->id);
                $summary['questions_updated']++;
                continue;
            }

            $question->update(['question_data' => $questionData]);
            $summary['questions_updated']++;
            $this->info('Updated question #'.$question->id);
        }

        $this->line('');
        $this->table(
            ['Metric', 'Count'],
            collect($summary)->map(fn ($count, $key) => [$key, $count])->values()->all()
        );

        if ($dryRun) {
            $this->comment('Dry-run complete. No database changes were made.');
        }

        return self::SUCCESS;
    }

    private function buildQuestionQuery(): Builder
    {
        $query = Question::query()
            ->where('question_type', self::QUESTION_TYPE)
            ->whereHas('quiz', fn (Builder $q) => $q->where('type', self::QUIZ_TYPE))
            ->orderBy('id');

        if ($this->option('question-id')) {
            $query->where('id', (int) $this->option('question-id'));
        }

        if ($this->option('quiz-id')) {
            $query->where('quiz_id', (int) $this->option('quiz-id'));
        }

        if ($this->option('lesson-id')) {
            $lesson = Lesson::query()->find(trim((string) $this->option('lesson-id')));
            if ($lesson?->quiz_id) {
                $query->where('quiz_id', $lesson->quiz_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($this->option('limit')) {
            $query->limit(max(1, (int) $this->option('limit')));
        }

        return $query;
    }
}
