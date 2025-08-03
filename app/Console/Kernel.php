<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

// 👇 Import your commands here
use App\Console\Commands\ExpireSubscriptions;
use App\Console\Commands\SendSubscriptionExpiryReminders;
use App\Console\Commands\AutoRenewSubscriptions;
class Kernel extends ConsoleKernel
{
    /**
     * Register Artisan commands.
     */
    protected $commands = [
        ExpireSubscriptions::class,
        SendSubscriptionExpiryReminders::class,
        AutoRenewSubscriptions::class, // 👈 Add this
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('subscriptions:expire')->daily();
        $schedule->command('subscriptions:remind')->daily();
        $schedule->command('subscriptions:renew')->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
