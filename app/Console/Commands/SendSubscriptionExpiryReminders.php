<?php

namespace App\Console\Commands;
use App\Models\Subscription;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionExpiryReminderMail;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendSubscriptionExpiryReminders extends Command
{
    protected $signature = 'subscriptions:remind';
    protected $description = 'Send reminder emails 3 days before subscription expiry';

    public function handle()
    {
        $targetDate = Carbon::now()->addDays(3)->toDateString();

        $subscriptions = Subscription::with('user')
            ->where('status', 'active')
            ->whereDate('renewal_date', $targetDate)
            ->get();

        foreach ($subscriptions as $subscription) {
            if ($subscription->user && $subscription->user->email) {
                Mail::to($subscription->user->email)
                    ->send(new SubscriptionExpiryReminderMail($subscription->user, $subscription->renewal_date));

                $this->info("Reminder sent to: {$subscription->user->email}");
            }
        }

        $this->info('Subscription reminder job completed.');
    }
}
