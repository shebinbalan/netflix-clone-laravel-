@extends('layouts.frontend')

@section('title', 'Profile Settings')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8 col-lg-6">
        <h2 class="mb-4 text-center">Profile Settings</h2>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success">Profile updated successfully.</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            {{-- Name --}}
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Avatar --}}
            @if ($user->avatar)
                <div class="mb-3 text-center">
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle" width="100" height="100">
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Avatar (optional)</label>
                <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror">
                @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Preferred Genres --}}
            @if(!empty($user->preferences['genres']))
                <div class="alert alert-info">
                    <strong>Your Preferred Genres:</strong> {{ implode(', ', $user->preferences['genres']) }}
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Preferred Genres</label>
                <select name="preferences[genres][]" class="form-select" multiple>
                    @php
                        $genreOptions = ['action', 'drama', 'comedy', 'sci-fi', 'thriller'];
                        $selectedGenres = old('preferences.genres', $user->preferences['genres'] ?? []);
                    @endphp
                    @foreach ($genreOptions as $genre)
                        <option value="{{ $genre }}" {{ in_array($genre, $selectedGenres) ? 'selected' : '' }}>
                            {{ ucfirst($genre) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Language Preference --}}
            <div class="mb-3">
                <label class="form-label">Preferred Language</label>
                <select name="preferences[language]" class="form-select">
                    @php
                        $selectedLanguage = old('preferences.language', $user->preferences['language'] ?? '');
                    @endphp
                    <option value="">Select</option>
                    <option value="en" {{ $selectedLanguage === 'en' ? 'selected' : '' }}>English</option>
                    <option value="ml" {{ $selectedLanguage === 'ml' ? 'selected' : '' }}>Malayalam</option>
                    <option value="hi" {{ $selectedLanguage === 'hi' ? 'selected' : '' }}>Hindi</option>
                </select>
            </div>

            {{-- Age Restriction --}}
            <div class="mb-3">
                <label class="form-label">Content Age Limit</label>
                <select name="preferences[age_restriction]" class="form-select">
                    @php
                        $selectedAge = old('preferences.age_restriction', $user->preferences['age_restriction'] ?? '');
                    @endphp
                    <option value="">No Restriction</option>
                    <option value="13+" {{ $selectedAge === '13+' ? 'selected' : '' }}>13+</option>
                    <option value="16+" {{ $selectedAge === '16+' ? 'selected' : '' }}>16+</option>
                    <option value="18+" {{ $selectedAge === '18+' ? 'selected' : '' }}>18+</option>
                </select>
            </div>

            {{-- Dark Mode --}}
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="preferences[dark_mode]" value="1"
                    {{ old('preferences.dark_mode', $user->preferences['dark_mode'] ?? false) ? 'checked' : '' }}>
                <label class="form-check-label">Enable Dark Mode</label>
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label">New Password (optional)</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn btn-danger w-100">Update Profile</button>
        </form>

        <hr class="my-4">

        {{-- Account Deletion --}}
        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <div class="mb-3">
                <label class="form-label">Current Password to Delete Account</label>
                <input type="password" name="password" class="form-control @error('userDeletion.password') is-invalid @enderror">
                @error('userDeletion.password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-outline-danger w-100">Delete Account</button>
        </form>
    </div>
</div>

<hr class="my-5">
<h4 class="text-center mb-3">Watch History</h4>

@if($user->watchHistory->isEmpty())
    <p class="text-muted text-center">No watch history available.</p>
@else
    <ul class="list-group">
        @foreach($user->watchHistory as $history)
            <li class="list-group-item bg-dark text-white d-flex justify-content-between align-items-center">
                {{ $history->video_title }}
                <small>{{ $history->created_at->diffForHumans() }}</small>
            </li>
        @endforeach
    </ul>
@endif

{{{-- Subscription Info --}}
<div class="container mt-5">
    <h1 class="h4">👤 My Account</h1>

    <div class="card mt-3">
        <div class="card-header">📄 Subscription Details</div>
        <div class="card-body">
            @if($user->subscription)
                <p><strong>Plan:</strong> {{ ucfirst($user->subscription->plan) }}</p>
                <p><strong>Renewal Date:</strong> {{ \Carbon\Carbon::parse($user->subscription->renewal_date)->format('F j, Y') }}</p>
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

                {{-- Action buttons --}}
                @if ($status === 'active')
                    <form action="{{ route('subscription.cancel') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel your subscription?');">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger mt-2">Cancel Subscription</button>
                    </form>
                @elseif ($status === 'cancelled' || $status === 'expired')
                    <a href="{{ route('subscription.plans') }}" class="btn btn-primary mt-2">Reactivate / Choose Plan</a>
                @endif
            @else
                <p class="text-muted">No subscription found.</p>
                <a href="{{ route('subscription.plans') }}" class="btn btn-primary mt-2">Choose a Subscription Plan</a>
            @endif
        </div>
    </div>
</div>

@endsection
