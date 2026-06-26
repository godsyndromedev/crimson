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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    /*
    |--------------------------------------------------------------------------
    | Esports data providers
    |--------------------------------------------------------------------------
    | All offer a free tier. When a token is empty, the matching sync command
    | is skipped gracefully and the app runs on seeded demo data.
    */

    'pandascore' => [
        'token' => env('PANDASCORE_TOKEN'),
        'base_url' => env('PANDASCORE_BASE_URL', 'https://api.pandascore.co'),
    ],

    'opendota' => [
        'key' => env('OPENDOTA_KEY'),
        'base_url' => env('OPENDOTA_BASE_URL', 'https://api.opendota.com/api'),
    ],

    'stratz' => [
        'token' => env('STRATZ_TOKEN'),
        'base_url' => env('STRATZ_BASE_URL', 'https://api.stratz.com/graphql'),
    ],

    'steam' => [
        'key' => env('STEAM_API_KEY'),
    ],

];
