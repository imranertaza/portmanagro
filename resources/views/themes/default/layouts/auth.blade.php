<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $yieldedAuthTitle = html_entity_decode(trim((string) $__env->yieldContent('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $yieldedAuthDescription = html_entity_decode(trim((string) $__env->yieldContent('meta_description')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $yieldedAuthKeywords = html_entity_decode(trim((string) $__env->yieldContent('meta_keywords')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    @endphp
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => $yieldedAuthTitle,
        'seoDescription' => $yieldedAuthDescription,
        'seoKeywords' => $yieldedAuthKeywords,
        'seoPagePrefix' => $yieldedAuthTitle === '' ? 'Account Authentication' : '',
    ])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ getImageUrl($settings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Auth Page Specific CSS -->
    <link href="{{ theme_asset('css/auth.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="auth-page">

    <main class="auth-container">
        <article class="auth-glass-card">
            @yield('content')
        </article>
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ theme_asset('js/main.js') }}" defer></script>
    <script src="{{ theme_asset('js/auth.js') }}" defer></script>
    @stack('scripts')
</body>

</html>