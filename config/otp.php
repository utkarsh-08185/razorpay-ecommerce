<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OTP Lifecycle Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for NexaGlam dual-channel verification system.
    |
    */

    'ttl_minutes' => (int) env('OTP_TTL_MINUTES', 5),

    'resend_cooldown_seconds' => (int) env('OTP_RESEND_COOLDOWN_SECONDS', 60),

    'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),

    'max_resends' => (int) env('OTP_MAX_RESENDS', 5),

    'code_length' => 6,

    /*
    |--------------------------------------------------------------------------
    | SMS Provider Configuration
    |--------------------------------------------------------------------------
    |
    | Supported providers: 'log', 'testing', 'twilio', 'msg91'
    |
    */
    'sms' => [
        'provider' => env('SMS_PROVIDER', 'log'),
        'from' => env('SMS_FROM', 'NexaGlam'),

        'twilio' => [
            'sid' => env('TWILIO_SID'),
            'token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_PHONE_NUMBER'),
        ],

        'msg91' => [
            'auth_key' => env('MSG91_AUTH_KEY'),
            'sender_id' => env('MSG91_SENDER_ID'),
            'template_id' => env('MSG91_TEMPLATE_ID'),
        ],

        'fast2sms' => [
            'api_key' => env('FAST2SMS_API_KEY'),
        ],
    ],
];
