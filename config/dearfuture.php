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

    /*
    |--------------------------------------------------------------------------
    | Letter Photo Uploads & Cloudinary Storage
    |--------------------------------------------------------------------------
    |
    | Up to 3 optional photos per letter with a 10 MB combined total budget.
    | When Cloudinary credentials are present, assets are uploaded as private
    | authenticated objects; when absent in local dev/testing, they fall back
    | to Laravel's private local disk.
    |
    */
    'photos' => [
        'max_count' => (int) env('DEARFUTURE_PHOTO_MAX_COUNT', 3),
        'max_total_bytes' => (int) env('DEARFUTURE_PHOTO_MAX_TOTAL_BYTES', 10 * 1024 * 1024),
        'max_caption_length' => 160,
        'allowed_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'cloudinary' => [
            'cloud_name' => trim((string) env('CLOUDINARY_CLOUD_NAME', '')),
            'api_key' => trim((string) env('CLOUDINARY_API_KEY', '')),
            'api_secret' => trim((string) env('CLOUDINARY_API_SECRET', '')),
            'folder' => trim((string) env('CLOUDINARY_FOLDER', 'dearfuture/letters'), '/'),
        ],
    ],
];
