@extends('layouts.frontend')

@section('title', 'Manage Subscription')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">🔁 Manage Your Subscription</h2>

    @if($subscription)
        <p><strong>Plan:</strong> {{ ucfirst($subscription->plan) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($subscription->status) }}</p>
        <p><strong>Renews on:</strong> {{ \Carbon\Carbon::parse($subscription->renewal_date)->format('F j, Y') }}</p>
    @else
        <p class="text-muted">No active subscription found.</p>
    @endif

    <a href="{{ route('subscription.plans') }}" class="btn btn-outline-primary mt-3">Change Plan</a>
</div>
@endsection
