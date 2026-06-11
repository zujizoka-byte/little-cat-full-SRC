<?php

namespace App\Support\Slack;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class VoiceActingSlack
{
    public static function sendText(string $text): void
    {
        $webhook = config('services.slack.voice_acting_webhook');
        if (empty($webhook) || ! is_string($webhook)) {
            return;
        }

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->asJson()
                ->post($webhook, [
                    'text' => $text,
                ]);

            if (! $response->successful()) {
                Log::warning('Slack voice_acting_webhook request unsuccessful', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Slack voice_acting_webhook request failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    public static function truncate(string $text, int $maxBytes): string
    {
        if (strlen($text) <= $maxBytes) {
            return $text;
        }

        return substr($text, 0, $maxBytes - 20).'… [truncated]';
    }
}
