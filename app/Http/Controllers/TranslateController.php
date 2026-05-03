<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TranslateController extends Controller
{
    public function translate(Request $request): JsonResponse
    {
        $word = mb_strtolower(trim(
            $request->validate(['word' => ['required', 'string', 'max:100']])['word']
        ));

        $cacheKey = "word_trans.en.vi.{$word}";

        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return response()->json($cached);
        }

        $result = $this->fetchFromGoogle($word);

        if ($result) {
            Cache::put($cacheKey, $result, now()->addDays(30));
        }

        return response()->json($result ?? ['translation' => null, 'alternatives' => []]);
    }

    private function fetchFromGoogle(string $word): ?array
    {
        $url = 'https://translate.googleapis.com/translate_a/single?'
            . http_build_query(['client' => 'gtx', 'sl' => 'en', 'tl' => 'vi', 'dj' => '1', 'q' => $word])
            . '&dt=t&dt=bd';

        $response = Http::timeout(5)->get($url);

        if (!$response->successful()) {
            return null;
        }

        $data = $response->json();
        $dict = $data['dict'] ?? [];

        // sentences[0].trans is Google's chosen primary — same as the big text on translate.google.com
        $primary = trim($data['sentences'][0]['trans'] ?? '');

        if ($primary === '') {
            return null;
        }

        $alternatives = $this->extractAlternatives($dict, $primary);

        return ['translation' => $primary, 'alternatives' => $alternatives];
    }

    private function extractAlternatives(array $dict, string $primary): array
    {
        $alternatives = [];

        foreach ($dict as $group) {
            foreach ($group['entry'] ?? [] as $entry) {
                $term = trim($entry['word'] ?? '');
                if ($term === '' || mb_strtolower($term) === mb_strtolower($primary)) {
                    continue;
                }

                $alternatives[] = [
                    'pos' => $this->mapPos((string) ($group['pos'] ?? '')),
                    'term' => $term,
                    'tags' => array_slice($entry['reverse_translation'] ?? [], 0, 4),
                ];

                if (count($alternatives) >= 3) {
                    break 2;
                }
            }
        }

        return $alternatives;
    }

    private function mapPos(string $pos): string
    {
        return match (true) {
            str_contains($pos, 'noun') => 'danh từ',
            str_contains($pos, 'verb') => 'động từ',
            str_contains($pos, 'adjective') => 'tính từ',
            str_contains($pos, 'adverb') => 'trạng từ',
            str_contains($pos, 'preposition') => 'giới từ',
            str_contains($pos, 'conjunction') => 'liên từ',
            str_contains($pos, 'pronoun') => 'đại từ',
            str_contains($pos, 'interjection'), str_contains($pos, 'exclamation') => 'thán từ',
            str_contains($pos, 'article') => 'mạo từ',
            default => $pos,
        };
    }
}
