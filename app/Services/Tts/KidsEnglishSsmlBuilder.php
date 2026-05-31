<?php

namespace App\Services\Tts;

/**
 * SSML builder for kid-facing English (ages 3–8): word breaks + IPA fixes.
 */
class KidsEnglishSsmlBuilder
{
    public const BREAK_WORD = '75ms';

    public const BREAK_CLAUSE = '350ms';

    public const BREAK_SENTENCE = '600ms';

    /**
     * Words Neural2 often misreads — override with teaching-friendly US IPA.
     *
     * @return array<string, string>
     */
    public static function phonemeMap(): array
    {
        return [
            // "a bird" → /ə/ not /eɪ/
            'a' => 'ə',
            // "There are five" → clear /ɑr/, not swallowed or /eɪ/
            'are' => 'ɑr',
        ];
    }

    /**
     * @return array{0: string, 1: list<string>}
     */
    public static function build(string $text, bool $withMarks = false): array
    {
        $tokens = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $parts = [];
        foreach ($tokens as $i => $token) {
            $safe = self::renderToken($token);
            $break = self::breakAfter($token);
            if ($withMarks) {
                $parts[] = "<mark name=\"w{$i}\"/>{$safe}<break time=\"{$break}\"/>";
            } else {
                $parts[] = "{$safe}<break time=\"{$break}\"/>";
            }
        }

        return ['<speak>'.implode(' ', $parts).'</speak>', $tokens];
    }

    public static function renderToken(string $token): string
    {
        preg_match('/^(.*?)([.,!?;:]*)$/u', $token, $m);
        $word = $m[1] ?? $token;
        $punct = $m[2] ?? '';

        $lower = mb_strtolower($word);
        $phonemeMap = self::phonemeMap();

        if (isset($phonemeMap[$lower])) {
            $ipa = $phonemeMap[$lower];
            $safe = htmlspecialchars($word, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $safePunct = htmlspecialchars($punct, ENT_QUOTES | ENT_XML1, 'UTF-8');

            return "<phoneme alphabet=\"ipa\" ph=\"{$ipa}\">{$safe}</phoneme>{$safePunct}";
        }

        return htmlspecialchars($token, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    public static function breakAfter(string $token): string
    {
        if (preg_match('/[.!?]+$/u', $token)) {
            return self::BREAK_SENTENCE;
        }
        if (preg_match('/[,;:]+$/u', $token)) {
            return self::BREAK_CLAUSE;
        }

        return self::BREAK_WORD;
    }
}
