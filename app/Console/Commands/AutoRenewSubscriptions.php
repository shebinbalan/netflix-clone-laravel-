<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionRenewed;

class AutoRenewSubscriptions extends Command
{
    protected $signature = 'subscriptions:renew';
    protected $description = 'Auto-renew active subscriptions if renewal date is today';

    public function handle()
    {
        $today = Carbon::today();

        $subscriptions = Subscription::where('status', 'active')
            ->whereDate('renewal_date', $today)
            ->get();

        $count = 0;

        foreach ($subscriptions as $subscription) {
            if ($subscription->auto_renew ?? true) {
                // Simulate billing logic
                $billed = true; // Replace with real billing logic later

                if ($billed) {
                    $subscription->renewal_date = Carbon::parse($subscription->renewal_date)->addMonth();
                    $subscription->save();

                    $this->info("✅ Renewed subscription ID: {$subscription->id}");
                    $count++;

                    // Send confirmation email to user
                    if ($subscription->user && $subscription->user->email) {
                        Mail::to($subscription->user->email)
                            ->send(new SubscriptionRenewed($subscription));
                    }
                } else {
                    $this->error("❌ Billing failed for subscription ID: {$subscription->id}");
                }
            }
        }

        $this->info("🔁 Total auto-renewed: {$count} subscriptions.");
    }
}
