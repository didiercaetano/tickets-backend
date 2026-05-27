<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:close-daily-sessions')->weekdays()->dailyAt('23:59')->withoutOverlapping();
Schedule::command('app:generate-daily-sessions')->weekdays()->dailyAt('06:00')->withoutOverlapping();
