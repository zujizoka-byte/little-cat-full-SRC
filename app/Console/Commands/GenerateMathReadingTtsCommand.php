<?php

namespace App\Console\Commands;

use App\Models\Question;
use App\Models\Quiz;
use App\Services\Games\MathQuestionTtsService;
use App\Services\Games\QuestionReadingAudioService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Throwable;

class GenerateMathReadingTtsCommand extends Command
{
    /** @var list<string> */
    private const LEVEL_KEYS = [
        'rd1', 'rd2', 'rd3', 'rd4', 'rd5', 'rd6', 'rd7', 'rd8', 'rd9',
    ];

    protected $signature = 'math-reading:generate-tts
                            {--quiz-id= : Quiz ID (default: active math_reading quiz)}
                            {--level= : Only one level key, e.g. rd5}
                            {--force : Regenerate MP3 even when question_audio exists}
                            {--limit=0 : Max questions to process (0 = all matched)}
                            {--from-order=0 : Resume from order_index >= value}
                            {--delay=800 : Milliseconds to wait after each successful TTS call}
                            {--pause-every=50 : Pause after this many successful syntheses (0 = off)}
                            {--pause-seconds=30 : Seconds to pause between batches}
                            {--max-retries=4 : Max attempts per question on retryable API errors}
                            {--dry-run : List matched questions without calling Google TTS}';

    protected $description = 'Generate Google TTS MP3 for math reading comprehension questions (uses shared KidsEnglishSsmlBuilder + MathQuestionTtsService)';

    public function handle(QuestionReadingAudioService $audioService, MathQuestionTtsService $tts): int
    {
        if (! $tts->isConfigured()) {
            $this->error('Google TTS is not configured. Set GOOGLE_TTS_SERVICE_ACCOUNT_JSON.');

            return self::FAILURE;
        }

        $level = $this->option('level');
        if (is_string($level) && $level !== '') {
            if (! in_array($level, self::LEVEL_KEYS, true)) {
                $this->error('Invalid --level. Use rd1 … rd9.');

                return self::FAILURE;
            }
        } else {
            $level = null;
        }

        $quiz = $this->resolveQuiz();
        if ($quiz === null) {
            return self::FAILURE;
        }

        $force = (bool) $this->option('force');
        $limit = max(0, (int) $this->option('limit'));
        $fromOrder = max(0, (int) $this->option('from-order'));
        $delayMs = max(0, (int) $this->option('delay'));
        $pauseEvery = max(0, (int) $this->option('pause-every'));
        $pauseSeconds = max(1, (int) $this->option('pause-seconds'));
        $maxRetries = max(1, (int) $this->option('max-retries'));
        $dryRun = (bool) $this->option('dry-run');

        $query = $this->buildQuestionQuery($quiz->id, $level, $fromOrder, $force);
        $totalMatched = (clone $query)->count();

        if ($totalMatched === 0) {
            $this->info('No questions matched. Use --force to regenerate existing audio.');

            return self::SUCCESS;
        }

        $processCount = $limit > 0 ? min($limit, $totalMatched) : $totalMatched;

        $this->info("Quiz #{$quiz->id} — matched {$totalMatched}, will process {$processCount}.");
        $this->line("Rate limit: {$delayMs}ms delay/request".
            ($pauseEvery > 0 ? ", pause {$pauseSeconds}s every {$pauseEvery} successes" : '').'.');

        if ($dryRun) {
            $this->warn('Dry run — no Google TTS calls.');
            $query->orderBy('order_index')->limit($processCount)->get()->each(function (Question $question) {
                $key = $question->question_data['game_level_key'] ?? '?';
                $bankId = $question->question_data['bank_id'] ?? '?';
                $hasAudio = filled($question->question_audio) ? 'yes' : 'no';
                $this->line("#{$question->id} order={$question->order_index} {$key} bank={$bankId} audio={$hasAudio}");
            });

            return self::SUCCESS;
        }

        if (! $this->confirm('Start TTS generation?', true)) {
            $this->comment('Cancelled.');

            return self::SUCCESS;
        }

        $questions = $query->orderBy('order_index')->limit($processCount)->get();
        $bar = $this->output->createProgressBar($questions->count());
        $bar->start();

        $generated = 0;
        $skipped = 0;
        $failed = 0;
        $failures = [];

        foreach ($questions as $index => $question) {
            $levelKey = $question->question_data['game_level_key'] ?? '?';
            $bankId = $question->question_data['bank_id'] ?? '?';

            if (! $force && filled($question->question_audio)) {
                $skipped++;
                $bar->advance();

                continue;
            }

            try {
                $this->ensureAudioWithRetry($audioService, $question, $force, $maxRetries);
                $generated++;

                if ($delayMs > 0) {
                    usleep($delayMs * 1000);
                }

                if ($pauseEvery > 0 && $generated > 0 && $generated % $pauseEvery === 0 && $index < $questions->count() - 1) {
                    $bar->clear();
                    $this->newLine();
                    $this->comment("Batch pause ({$pauseSeconds}s) after {$generated} successful syntheses…");
                    sleep($pauseSeconds);
                    $bar->display();
                }
            } catch (Throwable $e) {
                $failed++;
                $failures[] = [
                    'id' => $question->id,
                    'level' => $levelKey,
                    'bank_id' => $bankId,
                    'message' => $e->getMessage(),
                ];
                report($e);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Done — generated: {$generated}, skipped: {$skipped}, failed: {$failed}.");

        if ($failures !== []) {
            $this->warn('Failures:');
            foreach ($failures as $failure) {
                $this->line("- #{$failure['id']} {$failure['level']} bank={$failure['bank_id']}: {$failure['message']}");
            }

            $this->comment('Re-run with --from-order=N to resume near the last success.');
        }

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function resolveQuiz(): ?Quiz
    {
        $quizId = (int) $this->option('quiz-id');
        if ($quizId > 0) {
            $quiz = Quiz::query()->find($quizId);
            if ($quiz === null) {
                $this->error("Quiz #{$quizId} not found.");

                return null;
            }

            return $quiz;
        }

        $quiz = Quiz::query()
            ->where('type', 'math_reading')
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if ($quiz === null) {
            $this->error('No active math_reading quiz found. Pass --quiz-id= or run MathReadingComprehensionSeeder first.');

            return null;
        }

        return $quiz;
    }

    /** @return Builder<Question> */
    private function buildQuestionQuery(int $quizId, ?string $level, int $fromOrder, bool $force): Builder
    {
        return Question::query()
            ->where('quiz_id', $quizId)
            ->where('question_type', 'multiple_choice')
            ->when($level !== null, fn (Builder $q) => $q->where('question_data->game_level_key', $level))
            ->when($fromOrder > 0, fn (Builder $q) => $q->where('order_index', '>=', $fromOrder))
            ->when(! $force, fn (Builder $q) => $q->where(function (Builder $inner) {
                $inner->whereNull('question_audio')->orWhere('question_audio', '');
            }));
    }

    private function ensureAudioWithRetry(
        QuestionReadingAudioService $audioService,
        Question $question,
        bool $force,
        int $maxRetries
    ): string {
        $attempt = 0;
        $backoffMs = 2000;

        while (true) {
            try {
                return $audioService->ensureAudio($question, forceRegenerate: $force);
            } catch (Throwable $e) {
                $attempt++;
                if ($attempt >= $maxRetries || ! $this->isRetryableError($e)) {
                    throw $e;
                }

                usleep($backoffMs * 1000);
                $backoffMs = min($backoffMs * 2, 60_000);
                $question->refresh();
            }
        }
    }

    private function isRetryableError(Throwable $e): bool
    {
        $message = $e->getMessage();

        return str_contains($message, '429')
            || str_contains($message, '503')
            || str_contains($message, 'RESOURCE_EXHAUSTED')
            || str_contains($message, 'quota')
            || str_contains($message, 'rate');
    }
}
