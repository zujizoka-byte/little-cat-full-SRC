<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'polly' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_POLLY_REGION', env('AWS_DEFAULT_REGION', 'us-east-1')),
        'account_id' => env('AWS_ACCOUNT_ID'),
        'application_tag_key' => env('AWS_APPLICATION_TAG_KEY'),
        'application_tag_value' => env('AWS_APPLICATION_TAG_VALUE'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
        // Incoming Webhook URL (https://api.slack.com/messaging/webhooks) — voice acting (queued / xong / lỗi).
        'voice_acting_webhook' => env('SLACK_VOICE_ACTING_WEBHOOK'),
    ],

    'zalo' => [
        'app_id' => env('ZALO_APP_ID', '762885569696449699'),
        'app_secret' => env('ZALO_APP_SECRET', 'miNQxDHk8F37GN3LfkUS'),
        // Must be FULL https URL and match exactly the value whitelisted in Zalo console.
        'redirect_uri' => env('ZALO_REDIRECT_URI', 'https://littlecat.vn/auth/zalo-auth/callback'),
        // Fixed OAuth endpoints per Zalo v4
        'authorize_url' => 'https://oauth.zaloapp.com/v4/permission',
        'token_url' => 'https://oauth.zaloapp.com/v4/access_token',
        'me_url' => 'https://graph.zalo.me/v2.0/me',
        'scope' => env('ZALO_SCOPE', 'profile'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID', '267928385365-i9ti4n5kghetbv427c63qu61frb48no3.apps.googleusercontent.com'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET', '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'),
        'redirect' => env('GOOGLE_REDIRECT_URI', 'https://littlecat.vn/auth/google/redirect/callback'),
        'translation_key' => env('GOOGLE_TRANSLATION_API_KEY'),
        'tts_key'          => env('GOOGLE_TTS_API_KEY'),
        'tts_account_json' => env('GOOGLE_TTS_SERVICE_ACCOUNT_JSON'),
    ],

    /*
    | ProcessVoiceActingRecordingJob
    | - unlimited: FFmpeg không setTimeout; job $timeout = 0 → worker không bật SIGALRM cho job này (chỉ cấu hình app).
    | - Khi tắt unlimited: ffmpeg_timeout + job_overhead; DB_QUEUE_RETRY_AFTER phải lớn hơn tổng thời gian job thực tế.
    | - overlap_lock_seconds: TTL lock WithoutOverlapping (khi unlimited nên đủ dài cho bài encode lâu).
    */
    'voice_acting' => [
        'unlimited' => filter_var(env('VOICE_ACTING_UNLIMITED'), FILTER_VALIDATE_BOOLEAN),
        'ffmpeg_timeout' => (int) env('VOICE_ACTING_FFMPEG_TIMEOUT', 1800),
        'job_overhead_seconds' => (int) env('VOICE_ACTING_JOB_OVERHEAD_SECONDS', 900),
        'overlap_lock_seconds' => (int) env('VOICE_ACTING_OVERLAP_LOCK_SECONDS', 604800),
        /** Bản ghi done có created_at cũ hơn N ngày sẽ bị batch expire (mặc định 2). */
        'retention_days' => (int) env('VOICE_ACTING_RETENTION_DAYS', 2),
    ],
];
