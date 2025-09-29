<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Siapkan presensi harian jam 00:59 WITA
        $schedule->command('presensi:prepare-today')
            ->timezone('Asia/Makassar')
            ->dailyAt('00:59');

        // Finalisasi hari jam 23:59 WITA
        $schedule->command('presensi:finalize-today')
            ->timezone('Asia/Makassar')
            ->dailyAt('23:00');
    }

    protected function commands(): void
    {
        // // PENTING: load semua command di app/Console/Commands
        $this->load(__DIR__ . '/Commands');

        // // opsional: muat routes console
        if (file_exists(base_path('routes/console.php'))) {
            require base_path('routes/console.php');
        }
    }
}
