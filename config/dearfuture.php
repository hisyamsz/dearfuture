<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Login Path
    |--------------------------------------------------------------------------
    |
    | Configurable relative URL path for the content-blind Admin Operations
    | Console sign-in screen. Defaults to "admin/login".
    |
    */
    'admin_path' => trim((string) env('ADMIN_PATH', 'admin/login'), '/'),

    /*
    |--------------------------------------------------------------------------
    | Scheduling & Quota Defaults
    |--------------------------------------------------------------------------
    |
    | Default maximum years ahead a sender may schedule a letter and daily
    | sender quota. Minimum delay is always +1 calendar day.
    |
    */
    'max_schedule_years' => (int) env('DEARFUTURE_MAX_SCHEDULE_YEARS', 10),
    'daily_letter_quota' => (int) env('DEARFUTURE_DAILY_LETTER_QUOTA', 5),

    /*
    |--------------------------------------------------------------------------
    | Anti-Abuse & Turnstile
    |--------------------------------------------------------------------------
    |
    | When Turnstile keys are absent (local/dev), a honeypot and encrypted
    | form-fill timing check protect public submissions.
    |
    */
    'min_form_fill_seconds' => (int) env('DEARFUTURE_MIN_FORM_FILL_SECONDS', env('APP_ENV') === 'testing' ? 0 : 3),

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],
];
