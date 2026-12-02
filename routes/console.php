<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\AdQueueService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ==========================================
// SEKENOVA - OTOMATISASI IKLAN
// ==========================================

// Periksa masa aktif iklan dan antrean setiap menit.
Schedule::call(function () {
    app(AdQueueService::class)->sync();
})->everyMinute()->name('sekenova-sync-ads');