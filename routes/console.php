<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Refresh domain/subscription statuses daily at 01:00
Schedule::command('bms:refresh-statuses')->dailyAt('01:00');

// Send expiry reminders daily at 08:00
Schedule::command('bms:send-reminders')->dailyAt('08:00');