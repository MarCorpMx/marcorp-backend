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

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
    ],

    'booking' => [
        'front_url' => env('BOOKING_FRONT_URL'),
    ],

    'rombi' => [

        'front_app_url' => env('ROMBI_APP_URL'),

        'front_principal_url' => env('ROMBI_FRONT_URL'),

        'support_url' => env('ROMBI_SUPPORT_URL'),

        'facebook_url' => env('ROMBI_FACEBOOK_URL'),

        'instagram_url' => env('ROMBI_INSTAGRAM_URL'),

        'whatsapp_number' => env('ROMBI_WHATSAPP_NUMBER'),

        'tagline' => env(
            'ROMBI_TAGLINE',
            'La forma inteligente de agendar'
        ),

    ],

    'marcorp' => [
        'front_principal_url' => env('MARCORP_URL'),
    ],

    'recaptcha' => [
        'secret_marcorp' => env('RECAPTCHA_SECRET_MARCORP'),
    ],

    'margaret' => [
        'driver'   => env('MARGARET_DRIVER', 'mock'),
        'provider' => env('MARGARET_PROVIDER', 'gemini'),
        'model'    => env('MARGARET_MODEL', 'gemini-2.5-flash'),
        'timeout'  => (int) env('MARGARET_TIMEOUT', 8),
        'retries'  => (int) env('MARGARET_RETRIES', 1),
        'rex_mode' => env('MARGARET_REX_MODE', 'enforce'),
        'key'      => env('GEMINI_KEY_MARGARET'),
    ],


];
