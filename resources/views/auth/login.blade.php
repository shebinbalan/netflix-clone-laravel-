@extends('layouts.frontend')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-5">
        <h2 class="mb-4 text-center">Login to Your Account</h2>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label for="password" class="form-label d-flex justify-content-between">
                    Password
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-muted small">Forgot?</a>
                    @endif
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    class="form-control @error('password') is-invalid @enderror" 
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-danger w-100">Login</button>
        </form>

        {{-- Register link --}}
        <p class="text-center mt-3 text-muted">
            Don't have an account? <a href="{{ route('register') }}">Register</a>
        </p>
    </div>
</div>
@endsection
