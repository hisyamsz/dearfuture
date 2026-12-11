<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('dearfuture:dispatch-due-letters')->everyMinute()->withoutOverlapping();
Schedule::command('dearfuture:cleanup-unverified-letters')->hourly()->withoutOverlapping();
