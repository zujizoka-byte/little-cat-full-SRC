<?php

namespace App\Services\Games;

use App\Models\Narration;
use App\Models\Question;

class QuestionReadingAudioService
{
    public function isReadingComprehensionQuestion(Question $question): bool
    {
        $question->loadMissing('quiz');

        if ($question->quiz?->type === 'math_reading') {
            return true;
        }

        $data = $question->question_data ?? [];

        return ($data['category'] ?? null) === 'reading_comprehension';
    }

    public function plainEnglishStem(string $htmlOrText): string
    {
        $text = strip_tags($htmlOrText);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    /**
     * Return MP3 URL — generate and persist when missing (or when forced).
     */
    public function ensureAudio(
        Question $question,
        ?string $overrideText = null,
        bool $forceRegenerate = false
    ): string {
        if (! $this->isReadingComprehensionQuestion($question)) {
            throw new \InvalidArgumentException('Question is not a reading comprehension item.');
        }

        if (! $forceRegenerate && filled($question->question_audio)) {
            return (string) $question->question_audio;
        }

        $oldAudioUrl = filled($question->question_audio) ? (string) $question->question_audio : null;

        $stem = $this->plainEnglishStem($overrideText ?? (string) $question->question_text);
        if ($stem === '') {
            throw new \InvalidArgumentException('Question text is empty.');
        }

        $tts = app(MathQuestionTtsService::class);
        if (! $tts->isConfigured()) {
            throw new \RuntimeException(
                'Google TTS is not configured. Set GOOGLE_TTS_SERVICE_ACCOUNT_JSON.'
            );
        }

        if ($forceRegenerate && $oldAudioUrl !== null) {
            $tts->deleteStoredAudioUrl($oldAudioUrl);
            $question->update(['question_audio' => null]);
        }

        $result = $tts->synthesizeEnglishStem($stem);
        $question->update(['question_audio' => $result['audio_url']]);
        $this->syncNarration($question, $stem, $result['audio_url']);

        return $result['audio_url'];
    }

    public function syncNarration(Question $question, string $text, string $audioUrl): void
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
