@php
    $currentRoute = \Illuminate\Support\Facades\Route::currentRouteName();
    $sidebarCustomer = $customer ?? \Illuminate\Support\Facades\Auth::guard('customer')->user();
    $sidebarFullName = $sidebarCustomer
        ? trim(($sidebarCustomer->firstname ?? '') . ' ' . ($sidebarCustomer->lastname ?? ''))
        : '';
    $sidebarInitial = $sidebarFullName !== '' ? strtoupper(mb_substr($sidebarFullName, 0, 1)) : 'C';
    $sidebarOrderCount = $stats['total_orders'] ?? null;
@endphp

@if ($sidebarCustomer)
    <aside class="cd-sidebar no-print" id="cdSidebar" aria-label="Customer account navigation">
        <div class="cd-sidebar-toggle-bar">
            <div class="cd-toggle-identity">
                @if (!empty($sidebarCustomer->pic))
                    <img src="{{ getImageUrl($sidebarCustomer->pic) }}" class="cd-toggle-avatar"
                        alt="{{ $sidebarFullName !== '' ? $sidebarFullName : 'Customer' }}">
                @else
                    <span class="cd-toggle-avatar cd-toggle-avatar-fallback" aria-hidden="true">{{ $sidebarInitial }}</span>
                @endif
                <span class="cd-toggle-name">{{ $sidebarFullName !== '' ? $sidebarFullName : 'My Account' }}</span>
            </div>
            <button type="button" class="cd-sidebar-toggle-btn" id="cdSidebarToggle"
                aria-expanded="false" aria-controls="cdSidebarBody">
                <span>Account Menu</span>
                <svg class="cd-toggle-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
            </button>
        </div>

        <div class="cd-sidebar-body" id="cdSidebarBody">
            <div class="cd-profile-summary">
            <div class="cd-avatar-wrap">
                @if (!empty($sidebarCustomer->pic))
                    <img src="{{ getImageUrl($sidebarCustomer->pic) }}" class="cd-avatar-img"
                        alt="{{ $sidebarFullName !== '' ? $sidebarFullName : 'Customer' }}">
                @else
                    <div class="cd-avatar-fallback" aria-hidden="true">{{ $sidebarInitial }}</div>
                @endif
            </div>
            <h2 class="cd-profile-name">{{ $sidebarFullName !== '' ? $sidebarFullName : 'Customer' }}</h2>
            @if (!empty($sidebarCustomer->email))
                <p class="cd-profile-email">{{ $sidebarCustomer->email }}</p>
            @endif
            @if ($sidebarCustomer->created_at)
                <span class="cd-member-pill">Member since {{ $sidebarCustomer->created_at->format('Y') }}</span>
            @endif
        </div>

        <nav class="cd-nav" aria-label="Dashboard menu">
            <a class="cd-nav-link {{ $currentRoute === 'customer.dashboard' ? 'is-active' : '' }}"
                href="{{ route('customer.dashboard') }}"
                @if ($currentRoute === 'customer.dashboard') aria-current="page" @endif>
                <span class="cd-nav-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>
                </span>
                <span class="cd-nav-text">Dashboard</span>
            </a>

            <a class="cd-nav-link {{ str_contains((string) $currentRoute, 'customer.orders') || $currentRoute === 'customer.invoice' ? 'is-active' : '' }}"
                href="{{ route('customer.orders') }}"
                @if (str_contains((string) $currentRoute, 'customer.orders') || $currentRoute === 'customer.invoice') aria-current="page" @endif>
                <span class="cd-nav-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </span>
                <span class="cd-nav-text">My Orders</span>
                @if ($sidebarOrderCount !== null && $sidebarOrderCount > 0)
                    <span class="cd-nav-badge">{{ $sidebarOrderCount }}</span>
                @endif
            </a>

            <a class="cd-nav-link {{ $currentRoute === 'customer.profile' ? 'is-active' : '' }}"
                href="{{ route('customer.profile') }}"
                @if ($currentRoute === 'customer.profile') aria-current="page" @endif>
                <span class="cd-nav-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </span>
                <span class="cd-nav-text">Profile</span>
            </a>

            <!-- <a class="cd-nav-link {{ $currentRoute === 'favorite' ? 'is-active' : '' }}"
                href="{{ route('favorite') }}"
                @if ($currentRoute === 'favorite') aria-current="page" @endif>
                <span class="cd-nav-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                    </svg>
                </span>
                <span class="cd-nav-text">Wishlist</span>
                @if (!empty($stats['wishlist_count']))
                    <span class="cd-nav-badge">{{ $stats['wishlist_count'] }}</span>
                @endif
            </a> -->

            <a class="cd-nav-link {{ request()->is('cart') ? 'is-active' : '' }}"
                href="{{ url('/cart') }}"
                @if (request()->is('cart')) aria-current="page" @endif>
                <span class="cd-nav-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 4h2l2.4 11h10.2L20 7H6" />
                        <circle cx="9" cy="19.5" r="1.5" />
                        <circle cx="17" cy="19.5" r="1.5" />
                    </svg>
                </span>
                <span class="cd-nav-text">Cart</span>
            </a>

            <!-- <a class="cd-nav-link {{ $currentRoute === 'customer.points' ? 'is-active' : '' }}"
                href="{{ route('customer.points') }}">
                <span class="cd-nav-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="6" />
                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
                    </svg>
                </span>
                <span class="cd-nav-text">Points</span>
            </a> -->

            <hr class="cd-nav-divider">

            <a class="cd-nav-link" href="{{ route('products') }}">
                <span class="cd-nav-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                        <path d="M3 6h18" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                </span>
                <span class="cd-nav-text">Browse Shop</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="cd-logout-form">
                @csrf
                <button type="submit" class="cd-nav-link cd-logout-btn">
                    <span class="cd-nav-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </span>
                    <span class="cd-nav-text">Sign out</span>
                </button>
            </form>
        </nav>
        </div>
    </aside>

    <script>
        (function () {
            var sidebar = document.getElementById('cdSidebar');
            var toggleBtn = document.getElementById('cdSidebarToggle');
            if (!sidebar || !toggleBtn || toggleBtn.dataset.bound === '1') return;
            toggleBtn.dataset.bound = '1';

            function setOpen(open) {
                sidebar.classList.toggle('is-open', open);
                toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            toggleBtn.addEventListener('click', function () {
                setOpen(!sidebar.classList.contains('is-open'));
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
                    setOpen(false);
                    toggleBtn.focus();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 960 && sidebar.classList.contains('is-open')) {
                    setOpen(false);
                }
            });
        })();
    </script>
@endif
