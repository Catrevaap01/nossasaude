<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        // Commands\ClinicalStats::class,
        // Commands\ClinicalCleanup::class,
        // Commands\ChatCleanup::class,
        // Commands\ShiftCleanup::class,
        // Commands\SessionCleanup::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('clinical:cleanup')->dailyAt('02:00');
        // $schedule->command('chat:cleanup')->hourly();
        // $schedule->command('shifts:cleanup')->everyThirtyMinutes();
        // $schedule->command('sessions:cleanup')->everySixHours();
        // $schedule->command('clinical:stats')->dailyAt('23:59');
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
