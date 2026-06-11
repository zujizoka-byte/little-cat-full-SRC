<?php

namespace App\Console\Commands\QuizzeLittlefox;

use App\Models\Lesson;
use App\Models\Question;
use App\Models\Video;
use App\Services\Quiz\QuizImageSelectionFrameService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Symfony\Component\Process\Process;

class ExtractQuizImageSelectionFramesCommand extends Command
{
    private const QUIZ_TYPE = 'littlefox';

    protected $signature = 'quiz:littlefox:extract-image-selection-frames
                            {--lesson-id= : Scope by lesson quiz (recommended)}
                            {--question-type=image_selection : Question type to process}
                            {--question-id= : Process a single question id}
                            {--quiz-id= : Process questions in a quiz id}
                            {--limit= : Limit number of questions}
                            {--width=640 : Output frame width in pixels}
                            {--verify : Verify frame files on storage for lesson/question type (no extract)}
                            {--force : Re-extract frames even when image_path already exists}
                            {--dry-run : Preview without writing files or DB}';

    protected $description = 'Extract or verify WebP quiz frames for Littlefox questions by lesson and question type';

    public function handle(QuizImageSelectionFrameService $frameService): int
    {
        $verify = (bool) $this->option('verify');
        $questionType = (string) $this->option('question-type');

        if ($verify) {
            return $this->handleVerify($frameService, $questionType);
        }

        if (! $this->assertFfmpegAvailable()) {
            return self::FAILURE;
        }

        return $this->handleExtract($frameService, $questionType);
    }

    private function handleVerify(QuizImageSelectionFrameService $frameService, string $questionType): int
    {
        $questions = $this->resolveQuestions($questionType);

        if ($questions->isEmpty()) {
            return self::SUCCESS;
        }

        $this->info(
            'Verifying '.$questions->count().' '
            .$questionType.' question(s)...'
        );

        $summary = [
            'questions' => 0,
            'options_ok' => 0,
            'options_missing_file' => 0,
            'options_missing_meta' => 0,
        ];

        foreach ($questions as $question) {
            $this->line('');
            $this->line('Question #'.$question->id.' | quiz #'.$question->quiz_id);

            $result = $this->inspectQuestionOptions($question, $frameService, false);

            foreach ($result['lines'] as $line) {
                $this->line($line);
            }

            $summary['questions']++;
            $summary['options_ok'] += $result['options_ok'];
            $summary['options_missing_file'] += $result['options_missing_file'];
            $summary['options_missing_meta'] += $result['options_missing_meta'];
        }

        $this->line('');
        $this->info('Verify complete.');
        $this->table(
            ['questions', 'options_ok', 'options_missing_file', 'options_missing_meta'],
            [[
                $summary['questions'],
                $summary['options_ok'],
                $summary['options_missing_file'],
                $summary['options_missing_meta'],
            ]]
        );

        return $summary['options_missing_file'] > 0 || $summary['options_missing_meta'] > 0
            ? self::FAILURE
            : self::SUCCESS;
    }

    private function handleExtract(QuizImageSelectionFrameService $frameService, string $questionType): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $width = max(160, (int) $this->option('width'));

        $questions = $this->resolveQuestions($questionType);

        if ($questions->isEmpty()) {
            return self::SUCCESS;
        }

        $this->info('Found '.$questions->count().' '.$questionType.' question(s) to process.');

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

                $inspected = $this->inspectOption($question, $index, $option, $frameService);

                if ($inspected['status'] === 'missing_meta') {
                    $summary['options_failed']++;
                    $this->warn($inspected['message']);
                    continue;
                }

                $optionId = $inspected['option_id'];
                $frameTime = $inspected['frame_time'];
                $storageKey = $inspected['storage_key'];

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
                    $videoId = (string) ($option['video_id'] ?? '');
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
                $question->update(['question_data' => $questionData]);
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

    /**
     * @return Collection<int, Question>
     */
    private function resolveQuestions(string $questionType): Collection
    {
        $lesson = $this->resolveLessonContext();

        if ($lesson === false) {
            return collect();
        }

        $query = $this->buildQuestionQuery($questionType, $lesson);
        $questions = $query->get();

        if ($questions->isEmpty()) {
            $this->warn($this->buildEmptyResultMessage($questionType, $lesson));
        }

        return $questions;
    }

    /**
     * @return Lesson|null|false null = no lesson filter, false = invalid lesson context
     */
    private function resolveLessonContext(): Lesson|null|false
    {
        $lessonId = $this->option('lesson-id');
        if ($lessonId === null) {
            return null;
        }

        $lesson = Lesson::query()->find(trim((string) $lessonId));
        if (! $lesson) {
            $this->error('Lesson '.$lessonId.' not found.');

            return false;
        }

        $this->line('Lesson #'.$lesson->id.' | '.$lesson->name.' | quiz_id='.($lesson->quiz_id ?? 'null'));

        if (! $lesson->quiz_id) {
            $this->error('Lesson #'.$lesson->id.' has no quiz_id. Run seed command first.');

            return false;
        }

        return $lesson;
    }

    private function buildEmptyResultMessage(string $questionType, ?Lesson $lesson): string
    {
        if ($lesson) {
            return 'No '.$questionType.' questions found for lesson #'
                .$lesson->id.' (quiz #'.$lesson->quiz_id.').';
        }

        return 'No '.$questionType.' questions found for '.self::QUIZ_TYPE.' quizzes.';
    }

    private function buildQuestionQuery(string $questionType, Lesson|null|false $lesson): Builder
    {
        $query = Question::query()
            ->where('question_type', $questionType)
            ->orderBy('quiz_id')
            ->orderBy('order_index')
            ->orderBy('id');

        if ($lesson instanceof Lesson) {
            $query->where('quiz_id', $lesson->quiz_id);
        } else {
            $query->whereHas('quiz', fn (Builder $q) => $q->where('type', self::QUIZ_TYPE));
        }

        if ($this->option('question-id')) {
            $query->where('id', (int) $this->option('question-id'));
        }

        if ($this->option('quiz-id')) {
            $query->where('quiz_id', (int) $this->option('quiz-id'));
        }

        if ($this->option('limit')) {
            $query->limit(max(1, (int) $this->option('limit')));
        }

        return $query;
    }

    /**
     * @return array{
     *     lines: list<string>,
     *     options_ok: int,
     *     options_missing_file: int,
     *     options_missing_meta: int
     * }
     */
    private function inspectQuestionOptions(
        Question $question,
        QuizImageSelectionFrameService $frameService,
        bool $verboseMissingMeta = true
    ): array {
        $questionData = $question->question_data ?? [];
        $options = $questionData['options'] ?? [];

        $result = [
            'lines' => [],
            'options_ok' => 0,
            'options_missing_file' => 0,
            'options_missing_meta' => 0,
        ];

        if (! is_array($options) || $options === []) {
            $result['lines'][] = '  (no options)';

            return $result;
        }

        foreach ($options as $index => $option) {
            if (! is_array($option)) {
                continue;
            }

            $inspected = $this->inspectOption($question, $index, $option, $frameService);

            if ($inspected['status'] === 'missing_meta') {
                $result['options_missing_meta']++;
                if ($verboseMissingMeta) {
                    $result['lines'][] = '  '.$inspected['message'];
                }
                continue;
            }

            if ($frameService->frameExists($inspected['storage_key'])) {
                $result['options_ok']++;
                $result['lines'][] = '  ['.$inspected['option_id'].'] ok — '.$inspected['storage_key'];
                continue;
            }

            $result['options_missing_file']++;
            $result['lines'][] = '  ['.$inspected['option_id'].'] missing — '
                .$inspected['storage_key']
                .' @ '.$inspected['frame_time'];
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $option
     * @return array{
     *     status: 'ok'|'missing_meta',
     *     option_id: string,
     *     frame_time: string,
     *     storage_key: string,
     *     message: string
     * }
     */
    private function inspectOption(
        Question $question,
        int $index,
        array $option,
        QuizImageSelectionFrameService $frameService
    ): array {
        $optionId = (string) ($option['id'] ?? '');
        $videoId = (string) ($option['video_id'] ?? '');
        $frameTime = (string) ($option['time_of_frame_quiz'] ?? $option['start_time'] ?? '');

        if ($optionId === '' || $videoId === '' || $frameTime === '') {
            return [
                'status' => 'missing_meta',
                'option_id' => $optionId !== '' ? $optionId : '#'.$index,
                'frame_time' => $frameTime,
                'storage_key' => '',
                'message' => '['.($optionId !== '' ? $optionId : 'option #'.$index).'] missing id/video_id/frame time.',
            ];
        }

        $storageKey = (string) ($option['image_path'] ?? '');
        if ($storageKey === '') {
            $storageKey = $frameService->buildStorageKey($question->id, $optionId);
        }

        return [
            'status' => 'ok',
            'option_id' => $optionId,
            'frame_time' => $frameTime,
            'storage_key' => $storageKey,
            'message' => '',
        ];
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
