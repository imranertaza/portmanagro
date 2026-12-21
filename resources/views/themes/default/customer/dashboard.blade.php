<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => 'My Dashboard | Portman Dairy & Agro',
        'seoDescription' => 'Manage your Portman Agro account, track recent orders, and update your profile details.',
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
        $firstName = trim((string) ($customer->firstname ?? ''));
        $fullName = trim(($customer->firstname ?? '') . ' ' . ($customer->lastname ?? ''));
        $totalOrders = (int) ($stats['total_orders'] ?? $orders->count());
        $activeOrders = (int) ($stats['active_orders'] ?? 0);
        $completedOrders = (int) ($stats['completed_orders'] ?? 0);
        $totalSpent = (float) ($stats['total_spent'] ?? 0);
        $wishlistCount = (int) ($stats['wishlist_count'] ?? 0);
        $pointsBalance = (int) ($stats['points_balance'] ?? ($customer->point ?? 0));

        $statusTone = function (?int $statusId): string {
            return match ($statusId) {
                5 => 'is-success',
                2, 3, 15 => 'is-info',
                1 => 'is-warning',
                7, 8, 9, 10, 14, 16 => 'is-danger',
                11, 12, 13 => 'is-neutral',
                default => 'is-warning',
            };
        };
    @endphp

    <main class="cd-shell">
        <div class="wrap">
            <div class="cd-layout">
                @include('themes.default.customer.dashboard-sidebar')

                <div class="cd-main">
                    @if (session('success'))
                        <div class="cd-alert cd-alert-success" role="status">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Welcome Hero -->
                    <section class="cd-welcome" aria-label="Welcome summary">
                        <div class="cd-welcome-copy">
                            <span class="cd-welcome-badge">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                                </svg>
                                Customer Dashboard
                            </span>
                            <h1 class="cd-welcome-title">Welcome back, {{ $firstName !== '' ? $firstName : 'there' }}!</h1>
                            <p class="cd-welcome-text">
                                Check and track your recent orders, view invoices, manage your shipping details, and update your profile anytime.
                            </p>
                        </div>
                        <div class="cd-welcome-actions">
                            <a href="{{ route('customer.profile') }}" class="cd-btn cd-btn-light">
                                Edit Profile
                            </a>
                            <a href="{{ route('products') }}" class="cd-btn cd-btn-ghost">
                                Browse Products
                            </a>
                        </div>
                    </section>

                    <!-- Real Statistics Grid -->
                    <section class="cd-stats" aria-label="Order statistics">
                        <article class="cd-stat-card">
                            <span class="cd-stat-icon cd-tone-green" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                    <path d="M12 22V12" />
                                </svg>
                            </span>
                            <div class="cd-stat-copy">
                                <p class="cd-stat-label">Total Orders</p>
                                <p class="cd-stat-value">{{ number_format($totalOrders) }}</p>
                            </div>
                        </article>

                        <article class="cd-stat-card">
                            <span class="cd-stat-icon cd-tone-amber" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="3" width="15" height="13" rx="1" />
                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                                    <circle cx="5.5" cy="18.5" r="2.5" />
                                    <circle cx="18.5" cy="18.5" r="2.5" />
                                </svg>
                            </span>
                            <div class="cd-stat-copy">
                                <p class="cd-stat-label">Active Orders</p>
                                <p class="cd-stat-value">{{ number_format($activeOrders) }}</p>
                            </div>
                        </article>

                        <article class="cd-stat-card">
                            <span class="cd-stat-icon cd-tone-emerald" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                            </span>
                            <div class="cd-stat-copy">
                                <p class="cd-stat-label">Completed</p>
                                <p class="cd-stat-value">{{ number_format($completedOrders) }}</p>
                            </div>
                        </article>

                        <article class="cd-stat-card">
                            <span class="cd-stat-icon cd-tone-forest" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                                </svg>
                            </span>
                            <div class="cd-stat-copy">
                                <p class="cd-stat-label">Total Spent</p>
                                <p class="cd-stat-value">৳{{ number_format($totalSpent, 2) }}</p>
                            </div>
                        </article>
                    </section>

                    <!-- Recent Order History -->
                    <section class="cd-card" aria-label="Recent order history">
                        <div class="cd-card-head">
                            <div>
                                <h2 class="cd-card-title">Recent Order History</h2>
                                <p class="cd-card-sub">Your latest orders and delivery status</p>
                            </div>
                            <a href="{{ route('customer.orders') }}" class="cd-text-link">
                                <span>View All Orders</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </a>
                        </div>

                        @if ($orders->isNotEmpty())
                            <div class="cd-table-wrap">
                                <table class="cd-table">
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th class="cd-col-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $order)
                                            @php
                                                $orderAmount = (float) (($order->final_amount ?? 0) > 0 ? $order->final_amount : ($order->total ?? 0));
                                            @endphp
                                            <tr>
                                                <td>
                                                    <a href="{{ route('customer.orders.detail', $order->id) }}" class="cd-order-id">#{{ $order->id }}</a>
                                                    @if (!empty($order->invoice_no))
                                                        <span class="cd-order-inv">Inv {{ $order->invoice_no }}</span>
                                                    @endif
                                                </td>
                                                <td class="cd-date-cell">
                                                    {{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}
                                                </td>
                                                <td class="cd-amount-cell">৳{{ number_format($orderAmount, 2) }}</td>
                                                <td>
                                                    <span class="cd-status-pill {{ $statusTone((int) $order->status) }}">
                                                        {{ $order->status_name ?: 'Processing' }}
                                                    </span>
                                                </td>
                                                <td class="cd-col-end">
                                                    <div class="cd-row-actions">
                                                        <a href="{{ route('customer.orders.detail', $order->id) }}" class="cd-btn-sm">
                                                            Details
                                                        </a>
                                                        <a href="{{ route('customer.invoice', $order->id) }}" class="cd-icon-btn"
                                                            title="View invoice" aria-label="View invoice for order #{{ $order->id }}">
                                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                                <polyline points="14 2 14 8 20 8" />
                                                                <line x1="16" y1="13" x2="8" y2="13" />
                                                                <line x1="16" y1="17" x2="8" y2="17" />
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="cd-empty">
                                <span class="cd-empty-icon" aria-hidden="true">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                        <path d="M3 6h18" />
                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                    </svg>
                                </span>
                                <h3 class="cd-empty-title">No orders yet</h3>
                                <p class="cd-empty-text">You haven't placed any orders yet. Explore our farm-fresh natural products to place your first order.</p>
                                <a href="{{ route('products') }}" class="cd-btn cd-btn-primary">Start Shopping</a>
                            </div>
                        @endif
                    </section>

                    <!-- Account Overview & Rewards Row -->
                    <section class="cd-info-grid" aria-label="Account summary">
                        <article class="cd-card">
                            <div class="cd-card-head">
                                <h2 class="cd-card-title">Account Information</h2>
                                <a href="{{ route('customer.profile') }}" class="cd-text-link">
                                    <span>Edit</span>
                                </a>
                            </div>
                            <dl class="cd-detail-list">
                                <div class="cd-detail-row">
                                    <dt>Full name</dt>
                                    <dd>{{ $fullName !== '' ? $fullName : '—' }}</dd>
                                </div>
                                <div class="cd-detail-row">
                                    <dt>Email address</dt>
                                    <dd>{{ $customer->email ?: '—' }}</dd>
                                </div>
                                <div class="cd-detail-row">
                                    <dt>Phone number</dt>
                                    <dd>{{ !empty($customer->phone) ? $customer->phone : 'Not added yet' }}</dd>
                                </div>
                                <div class="cd-detail-row">
                                    <dt>Member since</dt>
                                    <dd>{{ $customer->created_at ? $customer->created_at->format('M d, Y') : '—' }}</dd>
                                </div>
                            </dl>
                        </article>

                        <article class="cd-card">
                            <div class="cd-card-head">
                                <h2 class="cd-card-title">Rewards &amp; Quick Links</h2>
                            </div>
                            <div class="cd-quick-list">
                                <a href="{{ route('customer.points') }}" class="cd-quick-item">
                                    <span class="cd-quick-icon cd-tone-amber" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="8" r="6" />
                                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
                                        </svg>
                                    </span>
                                    <span class="cd-quick-copy">
                                        <strong>Reward Points</strong>
                                        <span>{{ number_format($pointsBalance) }} pts available</span>
                                    </span>
                                    <svg class="cd-quick-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="9 18 15 12 9 6" />
                                    </svg>
                                </a>

                                <a href="{{ route('favorite') }}" class="cd-quick-item">
                                    <span class="cd-quick-icon cd-tone-green" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    </span>
                                    <span class="cd-quick-copy">
                                        <strong>My Wishlist</strong>
                                        <span>{{ number_format($wishlistCount) }} {{ $wishlistCount === 1 ? 'item' : 'items' }} saved</span>
                                    </span>
                                    <svg class="cd-quick-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="9 18 15 12 9 6" />
                                    </svg>
                                </a>

                                <a href="{{ url('/contact') }}" class="cd-quick-item">
                                    <span class="cd-quick-icon cd-tone-forest" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                        </svg>
                                    </span>
                                    <span class="cd-quick-copy">
                                        <strong>Customer Support</strong>
                                        <span>Need help with an order? Contact us</span>
                                    </span>
                                    <svg class="cd-quick-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="9 18 15 12 9 6" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <div id="ftr">
        @include('themes.default.partials.footer')
    </div>
</body>

</html>
