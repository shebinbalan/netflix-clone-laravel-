@extends('layouts.frontend')

@section('title', 'My Profile')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">👤 Welcome, {{ $user->name }}</h2>

    {{-- Basic Info --}}
    <div class="card mb-4">
        <div class="card-header">📄 Account Information</div>
        <div class="card-body">
            <p><strong>Email:</strong> {{ $user->email }}</p>

            @if ($user->avatar)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle" width="80" height="80" alt="Avatar">
                </div>
            @endif

            <p><strong>Joined on:</strong> {{ $user->created_at->format('F j, Y') }}</p>

            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">✏️ Edit Profile</a>
        </div>
    </div>

    {{-- Preferences --}}
    <div class="card mb-4">
        <div class="card-header">🎯 Preferences</div>
        <div class="card-body">
            @php
                $prefs = $user->preferences ?? [];
            @endphp
            <p><strong>Genres:</strong>
                {{ isset($prefs['genres']) ? implode(', ', $prefs['genres']) : 'Not set' }}
            </p>
            <p><strong>Language:</strong>
                {{ $prefs['language'] ?? 'Not set' }}
            </p>
            <p><strong>Age Restriction:</strong>
                {{ $prefs['age_restriction'] ?? 'No restriction' }}
            </p>
            <p><strong>Dark Mode:</strong>
                {{ !empty($prefs['dark_mode']) ? 'Enabled' : 'Disabled' }}
            </p>
        </div>
    </div>

    {{-- Subscription Info --}}
    <div class="card mb-4">
        <div class="card-header">💳 Subscription Details</div>
        <div class="card-body">
            @if($user->subscription)
                <p><strong>Plan:</strong>
                    @switch($user->subscription->plan)
                        @case('free') Free (₹0 / month) @break
                        @case('basic') Basic (₹199 / month) @break
                        @case('premium') Premium (₹499 / month) @break
                        @default {{ ucfirst($user->subscription->plan) }}
                    @endswitch
                </p>
                <p><strong>Status:</strong>
                    @php
                        $status = $user->subscription->status;
                        $badge = match($status) {
                            'active' => 'success',
                            'expired' => 'secondary',
                            'cancelled' => 'danger',
                            default => 'dark',
                        };
                    @endphp
                    <span class="badge bg-{{ $badge }}">{{ ucfirst($status) }}</span>
                </p>
                <p><strong>Renews on:</strong> {{ \Carbon\Carbon::parse($user->subscription->renewal_date)->format('F j, Y') }}</p>
                <a href="{{ route('subscription.manage') }}" class="btn btn-outline-secondary btn-sm">🔁 Manage Subscription</a>
            @else
                <p class="text-muted">No subscription found.</p>
                <a href="{{ route('subscription.plans') }}" class="btn btn-primary btn-sm">🛒 Choose a Plan</a>
            @endif
        </div>
    </div>

    {{-- Watch History (optional) --}}
    @if($user->watchHistory && $user->watchHistory->count())
        <div class="card mb-4">
            <div class="card-header">📺 Watch History</div>
            <ul class="list-group list-group-flush">
                @foreach($user->watchHistory as $history)
                    <li class="list-group-item d-flex justify-content-between">
                        {{ $history->video_title }}
                        <small class="text-muted">{{ $history->created_at->diffForHumans() }}</small>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
