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
    | ERP Integration
    |--------------------------------------------------------------------------
    */
    'sync' => [
        'api_key' => env('SYNC_API_KEY'),
    ],

    'erp' => [
        'api_url' => env('ERP_API_URL', 'https://erp.kimdopharma.com/'),
        'api_key' => env('ERP_API_KEY'),
        'timeout' => env('ERP_API_TIMEOUT', 30),
        'sync_interval' => env('ERP_SYNC_INTERVAL', 1), // phút
        // 'sync_interval' => env('ERP_SYNC_INTERVAL', 30), // giây
        'webhook_secret' => env('ERP_WEBHOOK_SECRET'),
        'allowed_ips' => array_filter(explode(',', env('ERP_ALLOWED_IPS', ''))),
    ],

    /*
    |--------------------------------------------------------------------------
    | Internal API (Cronjob/Scheduler)
    |--------------------------------------------------------------------------
    */
    'internal' => [
        'api_key' => env('INTERNAL_API_KEY'),
    ],

];
