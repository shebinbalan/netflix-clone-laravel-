<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use Carbon\Carbon;

class ExpireSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';
    protected $description = 'Mark subscriptions as expired if renewal_date has passed';

    public function handle()
    {
        $expiredCount = Subscription::where('status', 'active')
            ->whereDate('renewal_date', '<', Carbon::today())
            ->update(['status' => 'expired']);

        $this->info("✅ $expiredCount subscription(s) marked as expired.");
    }
}
