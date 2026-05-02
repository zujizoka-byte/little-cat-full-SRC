<?php

namespace App\Http\Controllers;

use App\Models\WordTranslation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TranslateController extends Controller
{
    public function translate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'word' => ['required', 'string', 'max:100'],
            'sentence' => ['nullable', 'string', 'max:500'],
            'translatable_type' => ['required', 'string', 'max:50'],
            'translatable_id' => ['required', 'string', 'max:26'],
        ]);

        $word = mb_strtolower(trim($data['word']));
        $sentence = isset($data['sentence']) ? trim($data['sentence']) : null;
        $sentenceHash = $sentence ? md5($sentence) : '';
        $translatableType = $data['translatable_type'];
        $translatableId = $data['translatable_id'];

        $cached = WordTranslation::where('translatable_type', $translatableType)
            ->where('translatable_id', $translatableId)
            ->where('word', $word)
            ->where('source_lang', 'en')
            ->where('target_lang', 'vi')
            ->where('sentence_hash', $sentenceHash)
            ->first();

        if ($cached) {
            return response()->json(['translation' => $cached->translation]);
        }

        $apiKey = config('services.google.translation_key');

        if (!$apiKey) {
            return response()->json(['translation' => null], 503);
        }

        $translation = $sentence
            ? $this->translateWithContext($word, $sentence, $apiKey)
            : $this->translateWord($word, $apiKey);

        if (!$translation) {
            return response()->json(['translation' => null]);
        }

        WordTranslation::create([
            'translatable_type' => $translatableType,
            'translatable_id' => $translatableId,
            'word' => $word,
            'sentence' => $sentence ?? '',
            'source_lang' => 'en',
            'target_lang' => 'vi',
            'sentence_hash' => $sentenceHash,
            'translation' => $translation,
        ]);

        return response()->json(['translation' => $translation]);
    }

    private function translateWithContext(string $word, string $sentence, string $apiKey): ?string
    {
        // Wrap the first occurrence of the word in <b> tags (case-insensitive)
        $markedSentence = preg_replace_callback(
            '/(?<!\p{L})' . preg_quote($word, '/') . '(?!\p{L})/iu',
            fn ($m) => '<b>' . $m[0] . '</b>',
            $sentence,
            1
        );

        $response = Http::get('https://translation.googleapis.com/language/translate/v2', [
            'key' => $apiKey,
            'q' => $markedSentence,
            'source' => 'en',
            'target' => 'vi',
            'format' => 'html',
        ]);

        if (!$response->successful()) {
            return null;
        }

        $translatedHtml = $response->json('data.translations.0.translatedText');

        if (!$translatedHtml) {
            return null;
        }

        // Extract the translated word from between <b> tags
        if (preg_match('/<b[^>]*>(.*?)<\/b>/iu', $translatedHtml, $m)) {
            $extracted = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($extracted !== '') {
                return $extracted;
            }
        }

        // Fallback: translate the word without context
        return $this->translateWord($word, $apiKey);
    }

    private function translateWord(string $word, string $apiKey): ?string
    {
        $response = Http::get('https://translation.googleapis.com/language/translate/v2', [
            'key' => $apiKey,
            'q' => $word,
            'source' => 'en',
            'target' => 'vi',
            'format' => 'text',
        ]);

        if (!$response->successful()) {
            return null;
        }

        return $response->json('data.translations.0.translatedText');
    }
}
