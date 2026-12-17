<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Payphone — Cajita de Pagos v2.0 (Ecuador)
    |--------------------------------------------------------------------------
    */
    'payphone' => [
        'enabled' => filter_var(env('PAYPHONE_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'token' => env('PAYPHONE_TOKEN', ''),
        'store_id' => env('PAYPHONE_STORE_ID', ''),
        'confirm_url' => env('PAYPHONE_CONFIRM_URL', 'https://paymentbox.payphonetodoesposible.com/api/confirm'),
        'currency' => env('PAYPHONE_CURRENCY', 'USD'),
        'tax_rate' => (float) env('PAYPHONE_TAX_RATE', 0),
    ],

];
