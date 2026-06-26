<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 | Periodic match-data sync. Active only when the matching API token is set;
 | otherwise the commands no-op. On a server, run `php artisan schedule:work`
 | (or a system cron calling `schedule:run` every minute).
 */
Schedule::command('crimson:sync-pandascore')
    ->hourly()
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('crimson:sync-opendota')
    ->everyFourHours()
    ->withoutOverlapping()
    ->runInBackground();
