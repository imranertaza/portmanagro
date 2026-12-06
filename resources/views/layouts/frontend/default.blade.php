<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => $page->meta_title ?: $page->page_title,
        'seoKeywords' => $page->meta_keyword,
        'seoDescription' => $page->meta_description,
        'seoOgTitle' => $page->og_title ?? null,
        'seoOgDescription' => $page->og_description ?? null,
        'seoOgImage' => $page->og_image ?? null,
        'seoStrictFallback' => true,
        'seoIncludeOg' => true,
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('themes/default/assets/css/portman-template.css') }}">
    <link rel="icon" href="{{ getImageUrl($settings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/x-icon">
    @stack('styles')
</head>

<body data-pg="about">
    <div id="hdr">
        @include('themes.default.partials.header')
    </div>

    <div class="pagehead">
        <div class="wrap">
            <h1 id="title">{{ $page->page_title }}</h1>
            <p class="crumb"><a href="{{ url('/') }}">Home</a> / {{ $page->breadcrumb ?: $page->page_title }}</p>
        </div>
    </div>

    <main class="page">
        <div class="wrap">
            @yield('page-content')
        </div>
    </main>

    <div id="ftr">
        @include('themes.default.partials.footer')
    </div>

    <script>
        (function () {
            try {
                const cart = JSON.parse(localStorage.getItem('pcart') || '{}');
                const countEl = document.querySelector('#count');
                if (countEl) {
                    countEl.textContent = Object.values(cart).reduce((a, b) => a + b, 0);
                }
            } catch (e) {}
        })();
    </script>
    @stack('scripts')
</body>

</html>
