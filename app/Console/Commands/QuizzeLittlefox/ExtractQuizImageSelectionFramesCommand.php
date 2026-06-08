<?php

namespace App\Console\Commands\QuizzeLittlefox;

use App\Models\Lesson;
use App\Models\Question;
use App\Models\Video;
use App\Services\Quiz\QuizImageSelectionFrameService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\Process\Process;

class ExtractQuizImageSelectionFramesCommand extends Command
{
    protected $signature = 'quiz:littlefox:extract-image-selection-frames
                            {--question-id= : Process a single question id}
                            {--quiz-id= : Process questions in a quiz id}
                            {--lesson-id= : Process questions for a lesson quiz}
                            {--limit= : Limit number of questions}
                            {--width=640 : Output frame width in pixels}
                            {--force : Re-extract frames even when image_path already exists}
                            {--dry-run : Preview without writing files or DB}';

    protected $description = 'Extract video frames as WebP for Littlefox image_selection quiz options';

    public function handle(QuizImageSelectionFrameService $frameService): int
    {
        if (! $this->assertFfmpegAvailable()) {
            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $width = max(160, (int) $this->option('width'));

        $questions = $this->buildQuestionQuery()->get();

        if ($questions->isEmpty()) {
            $this->warn('No image_selection questions found for littlefox quizzes.');

            return self::SUCCESS;
        }

        $this->info('Found '.$questions->count().' questions to process.');

        $summary = [
            'questions' => 0,
            'options_extracted' => 0,
            'options_skipped' => 0,
            'options_failed' => 0,
        ];

        $videoCache = [];

        foreach ($questions as $question) {
            $this->line('');
            $this->line('Question #'.$question->id.' | quiz #'.$question->quiz_id);

            $questionData = $question->question_data ?? [];
            $options = $questionData['options'] ?? [];

            if (! is_array($options) || $options === []) {
                $this->warn('Skipped: no options in question_data.');
                continue;
            }

            $changed = false;

            foreach ($options as $index => $option) {
                if (! is_array($option)) {
                    continue;
                }

                $optionId = (string) ($option['id'] ?? '');
                $videoId = (string) ($option['video_id'] ?? '');
                $frameTime = (string) ($option['time_of_frame_quiz'] ?? $option['start_time'] ?? '');

                if ($optionId === '' || $videoId === '' || $frameTime === '') {
                    $summary['options_failed']++;
                    $this->warn('Option #'.$index.': missing id/video_id/frame time.');
                    continue;
                }

                $storageKey = (string) ($option['image_path'] ?? '');
                if ($storageKey === '') {
                    $storageKey = $frameService->buildStorageKey($question->id, $optionId);
                }

                if (! $force && $frameService->frameExists($storageKey)) {
                    $summary['options_skipped']++;
                    $this->line('  ['.$optionId.'] skip — frame exists: '.$storageKey);

                    if (($option['image_path'] ?? '') !== $storageKey) {
                        $options[$index]['image_path'] = $storageKey;
                        $changed = true;
                    }

                    continue;
                }

                if ($dryRun) {
                    $summary['options_extracted']++;
                    $this->line('  ['.$optionId.'] dry-run — would extract @ '.$frameTime.' → '.$storageKey);
                    continue;
                }

                try {
                    $video = $videoCache[$videoId] ?? Video::query()->find($videoId);
                    if (! $video instanceof Video) {
                        throw new \RuntimeException('Video not found: '.$videoId);
                    }
                    $videoCache[$videoId] = $video;

                    $frameService->extractAndStore($video, $frameTime, $storageKey, $width);

                    $options[$index]['image_path'] = $storageKey;
                    $changed = true;
                    $summary['options_extracted']++;
                    $this->info('  ['.$optionId.'] extracted @ '.$frameTime.' → '.$storageKey);
                } catch (\Throwable $e) {
                    $summary['options_failed']++;
                    $this->error('  ['.$optionId.'] failed: '.$e->getMessage());
                }
            }

            if ($changed && ! $dryRun) {
                $questionData['options'] = $options;
                $question->question_data = $questionData;
                $question->save();
            }

            $summary['questions']++;
        }

        $this->line('');
        $this->info('Done.');
        $this->table(
            ['questions', 'options_extracted', 'options_skipped', 'options_failed'],
            [[
                $summary['questions'],
                $summary['options_extracted'],
                $summary['options_skipped'],
                $summary['options_failed'],
            ]]
        );

        return $summary['options_failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function buildQuestionQuery(): Builder
    {
        $query = Question::query()
            ->where('question_type', 'image_selection')
            ->whereHas('quiz', fn (Builder $q) => $q->where('type', 'littlefox'))
            ->orderBy('quiz_id')
            ->orderBy('order_index')
            ->orderBy('id');

        $questionId = $this->option('question-id');
        if ($questionId !== null) {
            $query->where('id', (int) $questionId);
        }

        $quizId = $this->option('quiz-id');
        if ($quizId !== null) {
            $query->where('quiz_id', (int) $quizId);
        }

        $lessonId = $this->option('lesson-id');
        if ($lessonId !== null) {
            $lesson = Lesson::query()->find((int) $lessonId);
            if ($lesson?->quiz_id) {
                $query->where('quiz_id', $lesson->quiz_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $limit = $this->option('limit');
        if ($limit !== null) {
            $query->limit(max(1, (int) $limit));
        }

        return $query;
    }

    private function assertFfmpegAvailable(): bool
    {
        $which = new Process(['which', 'ffmpeg']);
        $which->run();

        if (! $which->isSuccessful()) {
            $this->error('ffmpeg is not available on PATH.');

            return false;
        }

        return true;
    }
}
