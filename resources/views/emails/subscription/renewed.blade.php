@component('mail::message')
# Subscription Renewed 🎉

Hi {{ $subscription->user->name }},

Your **{{ ucfirst($subscription->plan) }}** subscription has been renewed successfully.

**Next Renewal Date:** {{ \Carbon\Carbon::parse($subscription->renewal_date)->toFormattedDateString() }}

Thanks for being with us!

@component('mail::button', ['url' => route('profile.show')])
View My Account
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
