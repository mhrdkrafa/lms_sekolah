<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

// Generate tagihan SPP bulanan otomatis di tanggal 25 setiap bulannya jam 01:00
Schedule::command('app:generate-bills')->monthlyOn(25, '01:00');

// Hitung denda keterlambatan setiap hari jam 02:00
Schedule::command('app:calculate-late-fees')->dailyAt('02:00');

// Kirim reminder tagihan mendekati jatuh tempo (setiap hari jam 07:00)
Schedule::command('app:send-bill-reminders')->dailyAt('07:00');
