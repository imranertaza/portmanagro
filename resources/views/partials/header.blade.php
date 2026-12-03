@php
  $headerSettings = \App\Models\Setting::allCached();
  $headerPhone = trim((string) (array_key_exists('phone', $headerSettings) ? $headerSettings['phone'] : ($settings['phone'] ?? '')));
  $headerPhoneHref = preg_replace('/[^0-9+]/', '', $headerPhone);
@endphp
<div class="topbar">
  <div class="wrap">
    <span>Free delivery on orders over ৳3,000.</span>
    @if($headerPhone !== '')
      <span>Call us: @if($headerPhoneHref !== '')<a href="tel:{{ $headerPhoneHref }}"
      style="color:inherit;text-decoration:none;">{{ $headerPhone }}</a>@else{{ $headerPhone }}@endif</span>
    @endif
  </div>
</div>

<header>
  <div class="wrap head">
    <a class="logo" href="{{ url('/') }}">
      <img src="{{ asset('themes/default/assets/portmanagro/image/WEb-Header-logo.webp') }}"
        alt="Portman Dairy &amp; Agro">
    </a>

    <form class="search" action="{{ url('/products') }}" role="search">
      <input type="search" name="q" placeholder="Search honey, nuts, seeds…" aria-label="Search products"
        value="{{ request('q') ?? request('search') }}">
      <button type="submit">Search</button>
    </form>

    <div class="tools">
      <a href="{{ url('/contact') }}">Help</a>
      <a class="cart-btn" href="{{ url('/cart') }}">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 4h2l2.4 11h10.2L20 7H6" />
          <circle cx="9" cy="19.5" r="1.5" />
          <circle cx="17" cy="19.5" r="1.5" />
        </svg>
        Cart <b id="count">0</b>
      </a>
    </div>
  </div>

  @php
    $headerMenu = \App\Models\Menu::getHeaderMenu();
    $headerMenuItems = $headerMenu ? $headerMenu->menus : collect();
    $resolveMenuHref = function ($item) {
      $raw = trim((string) ($item->url ?? '#'));
      if ($raw === '' || $raw === '#')
        return '#';
      if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
        return $raw;
      }
      return url($raw);
    };
    $isExternalHref = function (string $href): bool {
      if (!str_starts_with($href, 'http://') && !str_starts_with($href, 'https://')) {
        return false;
      }
      $host = parse_url($href, PHP_URL_HOST);
      return !empty($host) && strtolower($host) !== strtolower((string) request()->getHost());
    };
  @endphp
  <nav aria-label="Main navigation">
    <div class="wrap">
      @foreach($headerMenuItems as $menuItem)
        @php
          $itemHref = $resolveMenuHref($menuItem);
          $itemExternal = $isExternalHref($itemHref);
          $children = $menuItem->enabledChildren ?? collect();
        @endphp
        @if($children->isNotEmpty())
          <div class="nav-item has-sub">
            <div class="nav-parent-row">
              <a href="{{ $itemHref }}" class="nav-parent-link" @if($itemExternal) target="_blank" rel="noopener noreferrer"
              @endif>{{ $menuItem->name }}</a>
              <button type="button" class="nav-sub-toggle" aria-expanded="false"
                aria-label="Toggle {{ $menuItem->name }} submenu">
                <svg class="nav-caret" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 4.5l3 3 3-3" />
                </svg>
              </button>
            </div>
            <div class="nav-sub">
              @foreach($children as $child)
                @php
                  $childHref = $resolveMenuHref($child);
                  $childExternal = $isExternalHref($childHref);
                  $grandChildren = $child->enabledChildren ?? collect();
                @endphp
                <a href="{{ $childHref }}" class="nav-sub-link" @if($childExternal) target="_blank" rel="noopener noreferrer"
                @endif>{{ $child->name }}</a>
                @if($grandChildren->isNotEmpty())
                  @foreach($grandChildren as $gc)
                    @php
                      $gcHref = $resolveMenuHref($gc);
                      $gcExternal = $isExternalHref($gcHref);
                    @endphp
                    <a href="{{ $gcHref }}" class="nav-sub-link nav-sub-nested" @if($gcExternal) target="_blank"
                    rel="noopener noreferrer" @endif>{{ $gc->name }}</a>
                  @endforeach
                @endif
              @endforeach
            </div>
          </div>
        @else
          <a href="{{ $itemHref }}" @if($itemExternal) target="_blank" rel="noopener noreferrer"
          @endif>{{ $menuItem->name }}</a>
        @endif
      @endforeach
    </div>
  </nav>
</header>
<script>
  document.addEventListener('click', function (e) {
    var toggle = e.target.closest('.nav-sub-toggle');
    var hashParent = e.target.closest('.nav-item.has-sub > .nav-parent-row > a[href="#"]');
    if (toggle || hashParent) {
      if (hashParent) e.preventDefault();
      var item = (toggle || hashParent).closest('.nav-item.has-sub');
      var wasOpen = item.classList.contains('open');
      document.querySelectorAll('.nav-item.has-sub.open').forEach(function (el) {
        el.classList.remove('open');
        var b = el.querySelector('.nav-sub-toggle');
        if (b) b.setAttribute('aria-expanded', 'false');
      });
      if (!wasOpen) {
        item.classList.add('open');
        var btn = item.querySelector('.nav-sub-toggle');
        if (btn) btn.setAttribute('aria-expanded', 'true');
      }
      return;
    }
    if (!e.target.closest('.nav-item.has-sub')) {
      document.querySelectorAll('.nav-item.has-sub.open').forEach(function (el) {
        el.classList.remove('open');
        var b = el.querySelector('.nav-sub-toggle');
        if (b) b.setAttribute('aria-expanded', 'false');
      });
    }
  });
</script>