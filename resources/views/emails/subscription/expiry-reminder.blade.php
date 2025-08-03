@component('mail::message')
# Hey {{ $user->name }},

Your **{{ ucfirst($user->subscription->plan) }}** subscription is expiring soon!

**Renewal Date:** {{ \Carbon\Carbon::parse($renewalDate)->toFormattedDateString() }}

Please make sure to renew it in time to avoid service interruption.

@component('mail::button', ['url' => url('/subscription/renew')])
Renew Now
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
