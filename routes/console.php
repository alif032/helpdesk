<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Repositories\Interfaces\SlaRepositoryInterface;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal untuk menutup tiket otomatis (Auto-Close)
Schedule::call(function () {
    $slaRepo = app(SlaRepositoryInterface::class);
    $slaRepo->handleAutoCloseTickets();
})->hourly();
