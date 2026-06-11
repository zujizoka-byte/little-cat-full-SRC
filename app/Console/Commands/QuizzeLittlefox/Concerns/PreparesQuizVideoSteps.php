<?php

namespace App\Console\Commands\QuizzeLittlefox\Concerns;

use App\Models\VideoStep;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

trait PreparesQuizVideoSteps
{
    protected function prepareQuizSteps(EloquentCollection $steps): EloquentCollection
    {
        $seenKeys = [];

        return $steps
            ->filter(fn (VideoStep $step) => ! (bool) $step->ignore_quiz)
            ->map(function (VideoStep $step) {
                $step->content = $this->normalizeStepContent((string) $step->content);

                return $step;
            })
            ->filter(fn (VideoStep $step) => (string) $step->content !== '')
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

    protected function normalizeStepContent(string $content): string
    {
        $content = str_replace(["\xE2\x80\x98", "\xE2\x80\x99", "\xE2\x80\x9C", "\xE2\x80\x9D"], ["'", "'", '"', '"'], $content);
        $content = preg_replace('/\s+/u', ' ', $content);

        return trim((string) $content);
    }

    protected function buildDedupKey(string $content): string
    {
        $key = mb_strtolower($this->normalizeStepContent($content));
        $key = trim((string) preg_replace('/\s+/u', ' ', $key));

        return $key;
    }
}
