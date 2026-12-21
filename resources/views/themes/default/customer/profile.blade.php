<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => 'My Profile | Portman Dairy & Agro',
        'seoDescription' => 'Update your Portman Agro profile details, photo, and account password.',
    ])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('themes/default/assets/css/portman-template.css') }}">
    <link rel="icon" href="{{ getImageUrl($settings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/x-icon">
</head>

<body class="cd-body">
    <div id="hdr">
        @include('themes.default.partials.header')
    </div>

    @php
        $profileFullName = trim(($customer->firstname ?? '') . ' ' . ($customer->lastname ?? ''));
        $profileInitial = $profileFullName !== '' ? strtoupper(mb_substr($profileFullName, 0, 1)) : 'C';
    @endphp

    <main class="cd-shell">
        <div class="wrap">
            <div class="cd-layout">
                @include('themes.default.customer.dashboard-sidebar')

                <div class="cd-main">
                    <!-- Page Banner -->
                    <section class="cd-welcome cd-welcome-compact" aria-label="Profile header">
                        <div class="cd-welcome-copy">
                            <span class="cd-welcome-badge">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                Account Settings
                            </span>
                            <h1 class="cd-welcome-title">My Profile</h1>
                            <p class="cd-welcome-text">
                                Manage your profile photo, personal contact details, and password security.
                            </p>
                        </div>
                        <div class="cd-welcome-actions">
                            <a href="{{ route('customer.dashboard') }}" class="cd-btn cd-btn-ghost">
                                Back to Dashboard
                            </a>
                        </div>
                    </section>

                    @if (session('success'))
                        <div class="cd-alert cd-alert-success" id="profileSuccessAlert" role="status">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                            <span class="cd-alert-text">{{ session('success') }}</span>
                            <button type="button" class="cd-alert-close" data-dismiss-alert="profileSuccessAlert" aria-label="Dismiss notification">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="cd-alert cd-alert-error" role="alert">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <ul class="cd-alert-list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" class="cp-form" id="profileForm">
                        @csrf

                        <!-- Personal Information Card -->
                        <section class="cd-card" aria-labelledby="personalInfoHeading">
                            <div class="cp-card-head">
                                <span class="cp-section-icon cd-tone-green" aria-hidden="true">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="cd-card-title" id="personalInfoHeading">Personal Information</h2>
                                    <p class="cd-card-sub">Update your profile photo and contact details used for orders and invoices.</p>
                                </div>
                            </div>

                            <!-- Avatar Upload Row -->
                            <div class="cp-avatar-panel">
                                <div class="cp-avatar-frame" id="picPreviewWrap">
                                    @if (!empty($customer->pic))
                                        <img src="{{ getImageUrl($customer->pic) }}" id="picPreview"
                                            class="cp-avatar-img" alt="{{ $profileFullName !== '' ? $profileFullName : 'Customer avatar' }}">
                                    @else
                                        <div class="cp-avatar-fallback" id="picFallback" aria-hidden="true">{{ $profileInitial }}</div>
                                    @endif
                                </div>
                                <div class="cp-avatar-meta">
                                    <p class="cp-avatar-name">{{ $profileFullName !== '' ? $profileFullName : 'Customer' }}</p>
                                    <div class="cp-avatar-actions">
                                        <label for="pic" class="cp-upload-btn">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                                <circle cx="12" cy="13" r="4" />
                                            </svg>
                                            <span>Change Photo</span>
                                        </label>
                                        <input type="file" name="pic" id="pic" class="cp-file-input" accept="image/*">
                                    </div>
                                    <p class="cp-file-hint" id="picHint">JPG, PNG, GIF or WebP &bull; Max 2 MB</p>
                                    @error('pic')
                                        <p class="cp-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Personal Fields -->
                            <div class="cp-grid-2">
                                <div class="auth-field">
                                    <label for="firstname" class="auth-label">First Name <span class="cp-req" aria-hidden="true">*</span></label>
                                    <div class="auth-input-wrap">
                                        <span class="auth-input-lead" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg>
                                        </span>
                                        <input type="text" id="firstname" name="firstname"
                                            value="{{ old('firstname', $customer->firstname) }}"
                                            class="auth-input @error('firstname') is-invalid @enderror"
                                            placeholder="Enter first name" autocomplete="given-name" maxlength="64" required>
                                    </div>
                                    @error('firstname')
                                        <p class="cp-field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="auth-field">
                                    <label for="lastname" class="auth-label">Last Name <span class="cp-req" aria-hidden="true">*</span></label>
                                    <div class="auth-input-wrap">
                                        <span class="auth-input-lead" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg>
                                        </span>
                                        <input type="text" id="lastname" name="lastname"
                                            value="{{ old('lastname', $customer->lastname) }}"
                                            class="auth-input @error('lastname') is-invalid @enderror"
                                            placeholder="Enter last name" autocomplete="family-name" maxlength="64" required>
                                    </div>
                                    @error('lastname')
                                        <p class="cp-field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="auth-field">
                                    <label for="email" class="auth-label">Email Address <span class="cp-req" aria-hidden="true">*</span></label>
                                    <div class="auth-input-wrap">
                                        <span class="auth-input-lead" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                            </svg>
                                        </span>
                                        <input type="email" id="email" name="email"
                                            value="{{ old('email', $customer->email) }}"
                                            class="auth-input @error('email') is-invalid @enderror"
                                            placeholder="you@example.com" autocomplete="email" maxlength="96" required>
                                    </div>
                                    @error('email')
                                        <p class="cp-field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="auth-field">
                                    <label for="phone" class="auth-label">Phone Number <span class="auth-label-opt">(optional)</span></label>
                                    <div class="auth-input-wrap">
                                        <span class="auth-input-lead" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                            </svg>
                                        </span>
                                        <input type="text" id="phone" name="phone"
                                            value="{{ old('phone', $customer->phone) }}"
                                            class="auth-input @error('phone') is-invalid @enderror"
                                            placeholder="+880 1XXX-XXXXXX" autocomplete="tel" maxlength="32">
                                    </div>
                                    @error('phone')
                                        <p class="cp-field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        <!-- Security & Password Card -->
                        <section class="cd-card" aria-labelledby="securityHeading">
                            <div class="cp-card-head">
                                <span class="cp-section-icon cd-tone-forest" aria-hidden="true">
                                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                        <rect x="9" y="11" width="6" height="5" rx="1" />
                                        <path d="M10 11V9a2 2 0 1 1 4 0v2" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="cd-card-title" id="securityHeading">Security &amp; Password</h2>
                                    <p class="cd-card-sub">Leave these fields blank to keep your current password unchanged.</p>
                                </div>
                            </div>

                            <div class="cp-grid-3">
                                <div class="auth-field">
                                    <label for="current_password" class="auth-label">Current Password</label>
                                    <div class="auth-input-wrap">
                                        <span class="auth-input-lead" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                            </svg>
                                        </span>
                                        <input type="password" id="current_password" name="current_password"
                                            class="auth-input auth-input-has-trail @error('current_password') is-invalid @enderror"
                                            placeholder="Current password" autocomplete="current-password">
                                        <button type="button" class="auth-input-trail" data-toggle-password="current_password"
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
                                    @error('current_password')
                                        <p class="cp-field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="auth-field">
                                    <label for="new_password" class="auth-label">New Password</label>
                                    <div class="auth-input-wrap">
                                        <span class="auth-input-lead" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                            </svg>
                                        </span>
                                        <input type="password" id="new_password" name="new_password"
                                            class="auth-input auth-input-has-trail @error('new_password') is-invalid @enderror"
                                            placeholder="New password" autocomplete="new-password" minlength="6">
                                        <button type="button" class="auth-input-trail" data-toggle-password="new_password"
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
                                    <span class="auth-field-hint">Minimum 6 characters.</span>
                                    @error('new_password')
                                        <p class="cp-field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="auth-field">
                                    <label for="new_password_confirmation" class="auth-label">Confirm Password</label>
                                    <div class="auth-input-wrap">
                                        <span class="auth-input-lead" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                            </svg>
                                        </span>
                                        <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                            class="auth-input auth-input-has-trail"
                                            placeholder="Confirm password" autocomplete="new-password" minlength="6">
                                        <button type="button" class="auth-input-trail" data-toggle-password="new_password_confirmation"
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
                            </div>
                        </section>

                        <!-- Action Bar -->
                        <div class="cp-actions">
                            <p class="cp-actions-note">Fields marked with <span class="cp-req">*</span> are required.</p>
                            <div class="cp-actions-btns">
                                <a href="{{ route('customer.dashboard') }}" class="cd-btn cd-btn-outline">Cancel</a>
                                <button type="submit" class="cd-btn cd-btn-primary cp-save-btn">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Save Changes</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <div id="ftr">
        @include('themes.default.partials.footer')
    </div>

    <script>
        (function () {
            var picInput = document.getElementById('pic');
            var picWrap = document.getElementById('picPreviewWrap');
            var picHint = document.getElementById('picHint');

            if (picInput && picWrap) {
                picInput.addEventListener('change', function () {
                    var file = picInput.files && picInput.files[0];
                    if (!file) return;

                    var maxBytes = 2 * 1024 * 1024;
                    if (file.size > maxBytes) {
                        if (picHint) {
                            picHint.textContent = 'File is larger than 2 MB. Please choose a smaller image.';
                            picHint.classList.add('is-error');
                        }
                        picInput.value = '';
                        return;
                    }

                    if (picHint) {
                        picHint.textContent = 'Selected: ' + file.name;
                        picHint.classList.remove('is-error');
                    }

                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = document.getElementById('picPreview');
                        if (!img) {
                            img = document.createElement('img');
                            img.id = 'picPreview';
                            img.className = 'cp-avatar-img';
                            img.alt = 'Selected profile preview';
                            picWrap.innerHTML = '';
                            picWrap.appendChild(img);
                        }
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                });
            }

            document.addEventListener('click', function (e) {
                var dismiss = e.target.closest('[data-dismiss-alert]');
                if (dismiss) {
                    var alertEl = document.getElementById(dismiss.getAttribute('data-dismiss-alert'));
                    if (alertEl) alertEl.remove();
                    return;
                }

                var toggle = e.target.closest('[data-toggle-password]');
                if (!toggle) return;
                var input = document.getElementById(toggle.getAttribute('data-toggle-password'));
                if (!input) return;
                var showPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', showPassword ? 'text' : 'password');
                toggle.classList.toggle('is-visible', showPassword);
                toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            });

            var form = document.getElementById('profileForm');
            if (form) {
                form.addEventListener('submit', function () {
                    var btn = form.querySelector('.cp-save-btn');
                    if (btn && !btn.disabled) {
                        btn.classList.add('is-loading');
                    }
                });
            }

            window.addEventListener('pageshow', function () {
                document.querySelectorAll('.cp-save-btn.is-loading').forEach(function (btn) {
                    btn.classList.remove('is-loading');
                });
            });
        })();
    </script>
</body>

</html>
