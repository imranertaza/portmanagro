@extends('themes.default.layouts.auth')

@section('title', 'Create Account | Portman Dairy & Agro')
@section('panel_title', 'Join Portman Dairy & Agro')
@section('panel_subtitle', 'Create your free account to enjoy faster checkout, order tracking, and updates on fresh harvests.')

@section('content')
<div class="auth-form-header">
    <p class="auth-eyebrow">New Customer</p>
    <h1 class="auth-heading">Create account</h1>
    <p class="auth-subheading">Fill in your details below to get started.</p>
</div>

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

<form action="{{ route('signup.post') }}" method="POST" class="auth-form" novalidate>
    @csrf

    <div class="auth-field">
        <label for="signupName" class="auth-label">Full name</label>
        <div class="auth-input-wrap">
            <span class="auth-input-lead" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
            </span>
            <input type="text" id="signupName" name="name" class="auth-input @error('name') is-invalid @enderror"
                placeholder="Enter your full name" value="{{ old('name') }}" autocomplete="name" maxlength="64" required autofocus>
        </div>
    </div>

    <div class="auth-field">
        <label for="signupEmail" class="auth-label">Email address</label>
        <div class="auth-input-wrap">
            <span class="auth-input-lead" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2" />
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                </svg>
            </span>
            <input type="email" id="signupEmail" name="email" class="auth-input @error('email') is-invalid @enderror"
                placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" maxlength="96" required>
        </div>
    </div>

    <div class="auth-field">
        <label for="signupPhone" class="auth-label">Phone number <span class="auth-label-opt">(optional)</span></label>
        <div class="auth-input-wrap">
            <span class="auth-input-lead" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
            </span>
            <input type="tel" id="signupPhone" name="phone" class="auth-input @error('phone') is-invalid @enderror"
                placeholder="+880 1XXX-XXXXXX" value="{{ old('phone') }}" autocomplete="tel" maxlength="32">
        </div>
    </div>

    <div class="auth-field">
        <label for="signupPassword" class="auth-label">Password</label>
        <div class="auth-input-wrap">
            <span class="auth-input-lead" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
            </span>
            <input type="password" id="signupPassword" name="password" class="auth-input auth-input-has-trail @error('password') is-invalid @enderror"
                placeholder="At least 6 characters" autocomplete="new-password" minlength="6" required>
            <button type="button" class="auth-input-trail" data-toggle-password="signupPassword"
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
        <span class="auth-field-hint">Use at least 6 characters for a secure password.</span>
    </div>

    <button type="submit" class="auth-submit-btn">
        <span>Create account</span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="5" y1="12" x2="19" y2="12" />
            <polyline points="12 5 19 12 12 19" />
        </svg>
    </button>
</form>

<p class="auth-switch-text">
    Already have an account?
    <a href="{{ route('signin') }}" class="auth-switch-link">Sign in</a>
</p>
@endsection
