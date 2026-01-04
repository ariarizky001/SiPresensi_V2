<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule token cleanup daily at 2 AM
Schedule::command('tokens:cleanup --days=7 --unused-only --force')
    ->dailyAt('02:00')
    ->name('cleanup-unused-tokens')
    ->withoutOverlapping();

// Schedule cleanup of old tokens weekly
Schedule::command('tokens:cleanup --days=30 --force')
    ->weekly()
    ->sundays()
    ->at('03:00')
    ->name('cleanup-old-tokens')
    ->withoutOverlapping();
