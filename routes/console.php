<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Automated Daily Database Backup & Retention Cleanup at 02:00 AM
Schedule::command('db:backup --clean --keep=14 --days=30')
    ->dailyAt('02:00')
    ->name('mff-database-backup')
    ->withoutOverlapping()
    ->runInBackground();
