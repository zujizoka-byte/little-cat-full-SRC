<?php

namespace App\Services\Games;

use App\Services\Tts\KidsEnglishSsmlBuilder;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Google Cloud TTS for Math Little Cat reading-comprehension stems (plain English).
 */
class MathQuestionTtsService
{
    private const API_URL = 'https://texttospeech.googleapis.com/v1beta1/text:synthesize';

    private const LANG = 'en-US';

    private const SPEAKING_RATE = 0.85;

    private const VOLUME_DB = 6.0;

    private const SCOPE = 'https://www.googleapis.com/auth/cloud-platform';

    public function isConfigured(): bool
    {
        $jsonPath = config('services.google.tts_account_json');

        return is_string($jsonPath) && $jsonPath !== '' && file_exists($jsonPath);
    }

    /**
     * @return array{audio_url: string, speech_marks: array}
     */
    public function synthesizeEnglishStem(string $text): array
    {
        $plain = trim($text);
        if ($plain === '') {
            throw new \InvalidArgumentException('TTS text cannot be empty.');
        }

        [$ssml] = KidsEnglishSsmlBuilder::build($plain);

        $mp3Content = $this->requestMp3($ssml);
        $folder = config('app.env') === 'local' ? 'local_math_questions' : 'math_questions';
        $slug = Str::slug(Str::limit($plain, 48, ''));
        $audioUrl = $this->uploadMp3($mp3Content, $slug, $folder);

        return [
            'audio_url' => $audioUrl,
            'speech_marks' => [],
        ];
    }

    private function requestMp3(string $ssml): string
    {
        $response = Http::timeout(45)
            ->withToken($this->getAccessToken())
            ->post(self::API_URL, [
                'input' => ['ssml' => $ssml],
                'voice' => [
                    'languageCode' => self::LANG,
                    'name' => env('GOOGLE_TTS_VOICE', 'en-US-Neural2-F'),
                ],
                'audioConfig' => [
                    'audioEncoding' => 'MP3',
                    'speakingRate' => self::SPEAKING_RATE,
                    'volumeGainDb' => self::VOLUME_DB,
                ],
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException(
                'Google TTS API error '.$response->status().': '.$response->body()
            );
        }

        $mp3Content = base64_decode($response->json('audioContent') ?? '');
        if ($mp3Content === '' || $mp3Content === false) {
            throw new \RuntimeException('Google TTS returned empty audioContent.');
        }

        return $mp3Content;
    }

    private function getAccessToken(): string
    {
        $jsonPath = config('services.google.tts_account_json');
        if (! is_string($jsonPath) || $jsonPath === '' || ! file_exists($jsonPath)) {
            throw new \RuntimeException(
                'GOOGLE_TTS_SERVICE_ACCOUNT_JSON is missing or the file does not exist.'
            );
        }

        $keyData = json_decode((string) file_get_contents($jsonPath), true);
        if (! is_array($keyData)) {
            throw new \RuntimeException('Invalid Google TTS service account JSON.');
        }

        $credentials = new ServiceAccountCredentials(self::SCOPE, $keyData);
        $token = $credentials->fetchAuthToken();

        if (empty($token['access_token'])) {
            throw new \RuntimeException('Could not fetch Google TTS OAuth2 access token.');
        }

        return $token['access_token'];
    }

    private function uploadMp3(string $content, string $slug, string $folder): string
    {
        $path = $folder.'/'.$slug.'_'.Str::random(10).'.mp3';
        Storage::disk('vietnix')->put($path, $content, 'public');

        return Storage::disk('vietnix')->url($path);
    }

    /**
     * Delete a previously uploaded MP3 from Vietnix storage (best-effort).
     */
    public function deleteStoredAudioUrl(?string $url): void
    {
        if (! filled($url)) {
            return;
        }

        $path = $this->resolveStoragePathFromUrl($url);
        if ($path !== null && Storage::disk('vietnix')->exists($path)) {
            Storage::disk('vietnix')->delete($path);
        }
    }

    private function resolveStoragePathFromUrl(string $url): ?string
    {
        $urlPath = ltrim((string) parse_url($url, PHP_URL_PATH), '/');
        if ($urlPath === '') {
            return null;
        }

        foreach (['local_math_questions/', 'math_questions/'] as $prefix) {
            $pos = strpos($urlPath, $prefix);
            if ($pos !== false) {
                return substr($urlPath, $pos);
            }
        }

        $bucket = (string) config('filesystems.disks.vietnix.bucket');
        if ($bucket !== '' && str_starts_with($urlPath, $bucket.'/')) {
            return substr($urlPath, strlen($bucket) + 1);
        }

        return null;
    }
}
