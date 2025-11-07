<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Run visitor notification daily at the configured warning time (default 22:00)
        $schedule->command('notify:visitors')->dailyAt(config('visitation.sign_out_warning_time', '22:00'));
        // Send daily admin visitation report at 08:00 by default (can be adjusted)
        $schedule->command('report:daily')->dailyAt(env('DAILY_REPORT_TIME', '08:00'));
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
