<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Untuk shared hosting: cron cukup menjalankan `schedule:run` tiap menit.
 * Penjadwal lalu menguras antrean basis data sebentar dan berhenti, jadi
 * tidak ada proses latar yang berjalan terus.
 */
Schedule::command('queue:work', [
    '--stop-when-empty',
    '--max-time=50',
])->everyMinute();
