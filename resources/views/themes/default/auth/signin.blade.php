@extends('themes.default.layouts.auth')

@section('title', 'Sign In | Portman Dairy & Agro')
@section('panel_title', 'Welcome back to Portman Agro')
@section('panel_subtitle', 'Sign in to track your orders, download invoices, and manage your saved delivery addresses.')

@section('content')
<div class="auth-form-header">
    <p class="auth-eyebrow">Customer Account</p>
    <h1 class="auth-heading">Sign in</h1>
    <p class="auth-subheading">Enter your email and password to access your account.</p>
</div>

@if(session('success'))
    <div class="auth-alert auth-alert-success" role="status">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
            <polyline points="22 4 12 14.01 9 11.01" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="auth-alert auth-alert-error" role="alert">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('signin.post') }}" method="POST" class="auth-form" novalidate>
    @csrf

    <div class="auth-field">
        <label for="signinEmail" class="auth-label">Email address</label>
        <div class="auth-input-wrap">
            <span class="auth-input-lead" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2" />
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                </svg>
            </span>
            <input type="email" id="signinEmail" name="email" class="auth-input @error('email') is-invalid @enderror"
                placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>
    </div>

    <div class="auth-field">
        <div class="auth-label-row">
            <label for="signinPassword" class="auth-label">Password</label>
            <a href="{{ url('/contact') }}" class="auth-aux-link">Need help signing in?</a>
        </div>
        <div class="auth-input-wrap">
            <span class="auth-input-lead" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
            </span>
            <input type="password" id="signinPassword" name="password" class="auth-input auth-input-has-trail @error('password') is-invalid @enderror"
                placeholder="Enter your password" autocomplete="current-password" required>
            <button type="button" class="auth-input-trail" data-toggle-password="signinPassword"
                aria-label="Show password" aria-pressed="false">
                <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                    <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                    <line x1="1" y1="1" x2="23" y2="23" />
                </svg>
                <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </button>
        </div>
    </div>

    <div class="auth-meta-row">
        <label class="auth-checkbox">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <span>Keep me signed in</span>
        </label>
    </div>

    <button type="submit" class="auth-submit-btn">
        <span>Sign in</span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
        </svg>
    </button>
</form>

<p class="auth-switch-text">
    Don't have an account?
    <a href="{{ route('signup') }}" class="auth-switch-link">Create account</a>
</p>
@endsection
