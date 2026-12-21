<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $yieldedAuthTitle = html_entity_decode(trim((string) $__env->yieldContent('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $yieldedAuthDescription = html_entity_decode(trim((string) $__env->yieldContent('meta_description')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $yieldedAuthKeywords = html_entity_decode(trim((string) $__env->yieldContent('meta_keywords')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    @endphp
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => $yieldedAuthTitle,
        'seoDescription' => $yieldedAuthDescription,
        'seoKeywords' => $yieldedAuthKeywords,
        'seoPagePrefix' => $yieldedAuthTitle === '' ? 'Account' : '',
    ])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('themes/default/assets/css/portman-template.css') }}">
    <link rel="icon" href="{{ getImageUrl($settings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/x-icon">
    @stack('styles')
</head>

<body class="auth-body">
    <div id="hdr">
        @include('themes.default.partials.header')
    </div>

    <main class="auth-shell">
        <div class="auth-card">
            <aside class="auth-brand-panel" aria-label="Portman Agro benefits">
                <div class="auth-brand-top">
                    <span class="auth-brand-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                        Portman Dairy &amp; Agro
                    </span>
                    <h2 class="auth-brand-title">@yield('panel_title', 'Pure food, straight from the farm')</h2>
                    <p class="auth-brand-text">@yield('panel_subtitle', 'Access your orders, manage saved delivery addresses, and enjoy seamless shopping with Portman Agro.')</p>
                </div>

                <ul class="auth-brand-list">
                    <li>
                        <span class="auth-brand-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </span>
                        <div class="auth-brand-copy">
                            <strong>100% Authentic &amp; Pure</strong>
                            <span class="auth-brand-desc">Farm-sourced honey, ghee, gur, nuts &amp; natural staples.</span>
                        </div>
                    </li>
                    <li>
                        <span class="auth-brand-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="3" width="15" height="13" rx="1" />
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                                <circle cx="5.5" cy="18.5" r="2.5" />
                                <circle cx="18.5" cy="18.5" r="2.5" />
                            </svg>
                        </span>
                        <div class="auth-brand-copy">
                            <strong>Easy Order Tracking</strong>
                            <span class="auth-brand-desc">View real-time order updates and invoices anytime.</span>
                        </div>
                    </li>
                    <li>
                        <span class="auth-brand-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </span>
                        <div class="auth-brand-copy">
                            <strong>Faster Checkout</strong>
                            <span class="auth-brand-desc">Save your delivery details for quick reorders.</span>
                        </div>
                    </li>
                </ul>
            </aside>

            <section class="auth-form-panel">
                @yield('content')
            </section>
        </div>
    </main>

    <div id="ftr">
        @include('themes.default.partials.footer')
    </div>

    <script>
        (function () {
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-toggle-password]');
                if (!btn) return;
                var inputId = btn.getAttribute('data-toggle-password');
                var input = document.getElementById(inputId);
                if (!input) return;
                var showPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', showPassword ? 'text' : 'password');
                btn.classList.toggle('is-visible', showPassword);
                btn.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                btn.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            });

            document.querySelectorAll('.auth-form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    var submitBtn = form.querySelector('.auth-submit-btn');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.classList.add('is-loading');
                    }
                });
            });

            window.addEventListener('pageshow', function () {
                document.querySelectorAll('.auth-submit-btn.is-loading').forEach(function (btn) {
                    btn.classList.remove('is-loading');
                });
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
