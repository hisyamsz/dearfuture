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
    | Scheduling Bounds
    |--------------------------------------------------------------------------
    |
    | Default maximum years ahead a sender may schedule a letter. Minimum delay
    | is always +1 calendar day to block instant email relay abuse.
    |
    */
    'max_schedule_years' => (int) env('DEARFUTURE_MAX_SCHEDULE_YEARS', 10),
];
