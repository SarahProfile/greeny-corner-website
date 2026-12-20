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

    'plantid' => [
        'api_key' => env('PLANT_ID_API_KEY'),
    ],

    'firebase' => [
        'project_id' => env('FIREBASE_PROJECT_ID', 'greeny-corner'),
        'api_key' => env('FIREBASE_API_KEY'),
        'auth_domain' => env('FIREBASE_AUTH_DOMAIN'),
        'database_url' => env('FIREBASE_DATABASE_URL'),
        'storage_bucket' => env('FIREBASE_STORAGE_BUCKET'),
        'messaging_sender_id' => env('FIREBASE_MESSAGING_SENDER_ID'),
        'app_id' => env('FIREBASE_APP_ID'),
        'credentials_path' => env('FIREBASE_CREDENTIALS_PATH'),
    ],

    // Vision/text models tried in order through OpenRouter. A model that errors for any reason
    // (retired = 404, rate limit = 429, provider down = 5xx) falls through to the next one, so a
    // retirement like google/gemini-2.5-flash (gone 2026-12-03) no longer breaks every AI feature.
    // Override without a deploy: OPENROUTER_MODELS="a,b,c" in laravel.env.
    'openrouter' => [
        'models' => array_values(array_filter(array_map('trim', explode(',', env(
            'OPENROUTER_MODELS',
            'google/gemini-3.6-flash,google/gemini-3.5-flash-lite,google/gemini-2.5-flash-lite,google/gemma-4-31b-it:free'
        ))))),
    ],

];
