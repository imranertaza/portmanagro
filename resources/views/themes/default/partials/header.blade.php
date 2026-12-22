@php
  $headerSettings = \App\Models\Setting::allCached();
  $headerPhone = trim((string) (array_key_exists('phone', $headerSettings) ? $headerSettings['phone'] : ($settings['phone'] ?? '')));
  $headerPhoneHref = preg_replace('/[^0-9+]/', '', $headerPhone);
@endphp
<div class="topbar">
  <div class="wrap">
    <span>Free delivery on orders over ৳3,000.</span>
    @if($headerPhone !== '')
      <span>Call us: @if($headerPhoneHref !== '')<a href="tel:{{ $headerPhoneHref }}" style="color:inherit;text-decoration:none;">{{ $headerPhone }}</a>@else{{ $headerPhone }}@endif</span>
    @endif
  </div>
</div>

<header>
  <div class="wrap head">
    <button type="button" class="burger-btn" id="mobileNavOpen" aria-label="Open navigation menu" aria-expanded="false" aria-controls="mobileNavDrawer">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="3" y1="6" x2="21" y2="6" />
        <line x1="3" y1="12" x2="21" y2="12" />
        <line x1="3" y1="18" x2="21" y2="18" />
      </svg>
    </button>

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
      <a class="help-link" href="{{ url('/contact') }}">Help</a>

      <a class="cart-btn" href="{{ url('/cart') }}" aria-label="Cart">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M3 4h2l2.4 11h10.2L20 7H6" />
          <circle cx="9" cy="19.5" r="1.5" />
          <circle cx="17" cy="19.5" r="1.5" />
        </svg>
        <span class="cart-label">Cart</span> <b id="count">0</b>
      </a>

      @php
        $customerAuth = \Illuminate\Support\Facades\Auth::guard('customer');
        $isCustomerLoggedIn = $customerAuth->check();
        $customerUser = $isCustomerLoggedIn ? $customerAuth->user() : null;
        $customerDisplayName = $customerUser
          ? trim((string) (explode(' ', trim((string) ($customerUser->name ?? 'Account')))[0] ?: 'Account'))
          : 'Sign in';
      @endphp
      <div class="account-menu" id="accountMenu">
        <button type="button" class="account-trigger" id="accountTrigger"
          aria-expanded="false" aria-haspopup="true" aria-controls="accountPopover">
          <svg class="account-trigger-icon" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
          </svg>
          <span>{{ $customerDisplayName }}</span>
        </button>

        <div class="account-popover" id="accountPopover" role="menu" aria-label="Account menu" hidden>
          @if($isCustomerLoggedIn)
            <div class="account-popover-head">
              <p class="account-popover-title">Welcome, {{ $customerDisplayName }}</p>
              @if(!empty($customerUser->email))
                <p class="account-popover-sub">{{ $customerUser->email }}</p>
              @endif
            </div>
            <div class="account-popover-actions">
              <a href="{{ route('customer.dashboard') }}" class="account-btn account-btn-primary" role="menuitem">Dashboard</a>
              <a href="{{ route('customer.profile') }}" class="account-btn account-btn-outline" role="menuitem">Profile</a>
            </div>
            <hr class="account-popover-divider">
            <div class="account-popover-links">
              <a href="{{ route('customer.orders') }}" class="account-popover-link" role="menuitem">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="1" y="3" width="15" height="13" rx="1" />
                  <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                  <circle cx="5.5" cy="18.5" r="2.5" />
                  <circle cx="18.5" cy="18.5" r="2.5" />
                </svg>
                <span>Track an order</span>
              </a>
              <a href="{{ url('/contact') }}" class="account-popover-link" role="menuitem">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
                <span>Contact us</span>
              </a>
              <form method="POST" action="{{ route('logout') }}" class="account-logout-form">
                @csrf
                <button type="submit" class="account-popover-link account-logout-btn" role="menuitem">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                  </svg>
                  <span>Sign out</span>
                </button>
              </form>
            </div>
          @else
            <div class="account-popover-head">
              <p class="account-popover-title">Welcome</p>
              <p class="account-popover-sub">Sign in to see your orders and saved address</p>
            </div>
            <div class="account-popover-actions">
              <a href="{{ route('signin') }}" class="account-btn account-btn-primary" role="menuitem">Sign in</a>
              <a href="{{ route('signup') }}" class="account-btn account-btn-outline" role="menuitem">Create account</a>
            </div>
            <hr class="account-popover-divider">
            <div class="account-popover-links">
              <a href="{{ route('customer.orders') }}" class="account-popover-link" role="menuitem">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="1" y="3" width="15" height="13" rx="1" />
                  <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                  <circle cx="5.5" cy="18.5" r="2.5" />
                  <circle cx="18.5" cy="18.5" r="2.5" />
                </svg>
                <span>Track an order</span>
              </a>
              <a href="{{ url('/contact') }}" class="account-popover-link" role="menuitem">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
                <span>Contact us</span>
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  @php
    $headerMenu = \App\Models\Menu::getHeaderMenu();
    $headerMenuItems = $headerMenu ? $headerMenu->menus : collect();
    $resolveMenuHref = function ($item) {
      $raw = trim((string) ($item->url ?? '#'));
      if ($raw === '' || $raw === '#') return '#';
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
              <a href="{{ $itemHref }}" class="nav-parent-link"@if($itemExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $menuItem->name }}</a>
              <button type="button" class="nav-sub-toggle" aria-expanded="false" aria-label="Toggle {{ $menuItem->name }} submenu">
                <svg class="nav-caret" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4.5l3 3 3-3"/></svg>
              </button>
            </div>
            <div class="nav-sub">
              @foreach($children as $child)
                @php
                  $childHref = $resolveMenuHref($child);
                  $childExternal = $isExternalHref($childHref);
                  $grandChildren = $child->enabledChildren ?? collect();
                @endphp
                <a href="{{ $childHref }}" class="nav-sub-link"@if($childExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $child->name }}</a>
                @if($grandChildren->isNotEmpty())
                  @foreach($grandChildren as $gc)
                    @php
                      $gcHref = $resolveMenuHref($gc);
                      $gcExternal = $isExternalHref($gcHref);
                    @endphp
                    <a href="{{ $gcHref }}" class="nav-sub-link nav-sub-nested"@if($gcExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $gc->name }}</a>
                  @endforeach
                @endif
              @endforeach
            </div>
          </div>
        @else
          <a href="{{ $itemHref }}"@if($itemExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $menuItem->name }}</a>
        @endif
      @endforeach
    </div>
  </nav>
</header>

<div class="mobile-nav-backdrop" id="mobileNavBackdrop" hidden></div>
<aside class="mobile-nav-drawer" id="mobileNavDrawer" role="dialog" aria-modal="true" aria-label="Navigation menu" aria-hidden="true">
  <div class="mobile-nav-header">
    <span class="mobile-nav-title">Menu</span>
    <button type="button" class="mobile-nav-close" id="mobileNavClose" aria-label="Close navigation menu">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="18" y1="6" x2="6" y2="18" />
        <line x1="6" y1="6" x2="18" y2="18" />
      </svg>
    </button>
  </div>
  <div class="mobile-nav-body">
    <nav class="mobile-nav-list" aria-label="Mobile navigation">
      @foreach($headerMenuItems as $menuItem)
        @php
          $itemHref = $resolveMenuHref($menuItem);
          $itemExternal = $isExternalHref($itemHref);
          $children = $menuItem->enabledChildren ?? collect();
        @endphp
        @if($children->isNotEmpty())
          <div class="mobile-nav-item has-sub">
            <div class="mobile-nav-row">
              <a href="{{ $itemHref }}" class="mobile-nav-link"@if($itemExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $menuItem->name }}</a>
              <button type="button" class="mobile-sub-toggle" aria-expanded="false" aria-label="Toggle {{ $menuItem->name }} submenu">
                <svg class="nav-caret" width="14" height="14" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4.5l3 3 3-3"/></svg>
              </button>
            </div>
            <div class="mobile-nav-sub">
              @foreach($children as $child)
                @php
                  $childHref = $resolveMenuHref($child);
                  $childExternal = $isExternalHref($childHref);
                  $grandChildren = $child->enabledChildren ?? collect();
                @endphp
                <a href="{{ $childHref }}" class="mobile-nav-sub-link"@if($childExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $child->name }}</a>
                @if($grandChildren->isNotEmpty())
                  @foreach($grandChildren as $gc)
                    @php
                      $gcHref = $resolveMenuHref($gc);
                      $gcExternal = $isExternalHref($gcHref);
                    @endphp
                    <a href="{{ $gcHref }}" class="mobile-nav-sub-link mobile-nav-sub-nested"@if($gcExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $gc->name }}</a>
                  @endforeach
                @endif
              @endforeach
            </div>
          </div>
        @else
          <a href="{{ $itemHref }}" class="mobile-nav-link mobile-nav-single"@if($itemExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $menuItem->name }}</a>
        @endif
      @endforeach
    </nav>
    <div class="mobile-nav-help">
      <a href="{{ url('/contact') }}" class="mobile-nav-help-link">Help</a>
    </div>
    <div class="mobile-nav-account" aria-label="Customer account">
      @php
        $mobileCustomerAuth = \Illuminate\Support\Facades\Auth::guard('customer');
        $mobileCustomerRoute = request()->route() ? request()->route()->getName() : '';
      @endphp
      @if ($mobileCustomerAuth->check())
        <a href="{{ route('customer.dashboard') }}"
          class="mobile-nav-link mobile-nav-account-link {{ $mobileCustomerRoute === 'customer.dashboard' ? 'active' : '' }}"
          @if ($mobileCustomerRoute === 'customer.dashboard') aria-current="page" @endif>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>
          </svg><span>Dashboard</span>
        </a>
        <a href="{{ route('customer.profile') }}"
          class="mobile-nav-link mobile-nav-account-link {{ $mobileCustomerRoute === 'customer.profile' ? 'active' : '' }}"
          @if ($mobileCustomerRoute === 'customer.profile') aria-current="page" @endif>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg><span>Profile</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mobile-nav-account-form">
          @csrf
          <button type="submit" class="mobile-nav-link mobile-nav-account-link mobile-nav-logout">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
            </svg><span>Log out</span>
          </button>
        </form>
      @else
        <a href="{{ route('signin') }}" class="mobile-nav-link mobile-nav-account-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M12 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
          </svg><span>Log in</span>
        </a>
        <a href="{{ route('signup') }}" class="mobile-nav-link mobile-nav-account-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="8" r="4"/><path d="M3 21v-2a6 6 0 0 1 12 0v2"/><path d="M19 8v6M16 11h6"/>
          </svg><span>Register</span>
        </a>
      @endif
    </div>
  </div>
</aside>

<script>
(function () {
  var openBtn = document.getElementById('mobileNavOpen');
  var closeBtn = document.getElementById('mobileNavClose');
  var drawer = document.getElementById('mobileNavDrawer');
  var backdrop = document.getElementById('mobileNavBackdrop');

  function openDrawer() {
    if (!drawer || !backdrop || !openBtn) return;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    backdrop.hidden = false;
    backdrop.classList.add('is-open');
    openBtn.setAttribute('aria-expanded', 'true');
    document.body.classList.add('mobile-nav-open');
    if (closeBtn) closeBtn.focus();
  }

  function closeDrawer(restoreFocus) {
    if (!drawer || !backdrop || !openBtn) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    backdrop.classList.remove('is-open');
    backdrop.hidden = true;
    openBtn.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('mobile-nav-open');
    if (restoreFocus) openBtn.focus();
  }

  if (openBtn) openBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', function () { closeDrawer(true); });
  if (backdrop) backdrop.addEventListener('click', function () { closeDrawer(true); });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) {
      closeDrawer(true);
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 1024 && drawer && drawer.classList.contains('is-open')) {
      closeDrawer(false);
    }
  });

  if (drawer) {
    drawer.addEventListener('click', function (e) {
      var subToggle = e.target.closest('.mobile-sub-toggle');
      var hashParent = e.target.closest('.mobile-nav-item.has-sub > .mobile-nav-row > a[href="#"]');
      if (subToggle || hashParent) {
        if (hashParent) e.preventDefault();
        var item = (subToggle || hashParent).closest('.mobile-nav-item.has-sub');
        var isOpen = item.classList.toggle('open');
        var btn = item.querySelector('.mobile-sub-toggle');
        if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        return;
      }
      var navLink = e.target.closest('a[href]');
      if (navLink && navLink.getAttribute('href') !== '#') {
        closeDrawer(false);
      }
    });
  }
})();

(function () {
  var accountMenu = document.getElementById('accountMenu');
  var accountTrigger = document.getElementById('accountTrigger');
  var accountPopover = document.getElementById('accountPopover');
  if (!accountMenu || !accountTrigger || !accountPopover) return;

  function setAccountMenuOpen(open, restoreFocus) {
    accountMenu.classList.toggle('is-open', open);
    accountTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    accountPopover.hidden = !open;
    if (!open && restoreFocus) accountTrigger.focus();
  }

  accountTrigger.addEventListener('click', function (e) {
    e.stopPropagation();
    setAccountMenuOpen(!accountMenu.classList.contains('is-open'), false);
  });

  document.addEventListener('click', function (e) {
    if (accountMenu.classList.contains('is-open') && !accountMenu.contains(e.target)) {
      setAccountMenuOpen(false, false);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && accountMenu.classList.contains('is-open')) {
      setAccountMenuOpen(false, true);
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth <= 1024 && accountMenu.classList.contains('is-open')) {
      setAccountMenuOpen(false, false);
    }
  });
})();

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
