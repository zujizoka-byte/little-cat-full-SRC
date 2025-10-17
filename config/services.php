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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'zalo' => [
        'app_id' => env('ZALO_APP_ID', '762885569696449699'),
        'app_secret' => env('ZALO_APP_SECRET', 'miNQxDHk8F37GN3LfkUS'),
        // Must be FULL https URL and match exactly the value whitelisted in Zalo console.
        // Do NOT set a fallback default to avoid misconfiguration during deploy.
        'redirect_uri' => env('ZALO_REDIRECT_URI'),
        // Fixed OAuth endpoints per Zalo v4
        'authorize_url' => 'https://oauth.zaloapp.com/v4/permission',
        'token_url' => 'https://oauth.zaloapp.com/v4/access_token',
        'me_url' => 'https://graph.zalo.me/v2.0/me',
        'scope' => env('ZALO_SCOPE', 'profile'),
    ],

];
