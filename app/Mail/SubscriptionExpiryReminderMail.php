<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class SubscriptionExpiryReminderMail extends Mailable
{
    use Queueable, SerializesModels;

   use Queueable, SerializesModels;

    public $user;
    public $renewalDate;

    public function __construct(User $user, $renewalDate)
    {
        $this->user = $user;
        $this->renewalDate = $renewalDate;
    }

    public function build()
    {
        return $this->subject('Your Subscription is About to Expire')
                    ->markdown('emails.subscription.expiry-reminder');
    }
}
