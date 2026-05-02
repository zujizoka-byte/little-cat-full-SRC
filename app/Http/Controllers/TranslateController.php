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
        ]);

        $word = mb_strtolower(trim($data['word']));

        $cached = WordTranslation::where('word', $word)
            ->where('source_lang', 'en')
            ->where('target_lang', 'vi')
            ->first();

        if ($cached) {
            return response()->json(['translation' => $cached->translation]);
        }

        $apiKey = config('services.google.translation_key');

        if (!$apiKey) {
            return response()->json(['translation' => null], 503);
        }

        $response = Http::get('https://translation.googleapis.com/language/translate/v2', [
            'key' => $apiKey,
            'q' => $word,
            'source' => 'en',
            'target' => 'vi',
            'format' => 'text',
        ]);

        if (!$response->successful()) {
            return response()->json(['translation' => null], 503);
        }

        $translation = $response->json('data.translations.0.translatedText');

        if (!$translation) {
            return response()->json(['translation' => null]);
        }

        WordTranslation::create([
            'word' => $word,
            'source_lang' => 'en',
            'target_lang' => 'vi',
            'translation' => $translation,
        ]);

        return response()->json(['translation' => $translation]);
    }
}
