<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => 'My Orders | Portman Dairy & Agro',
        'seoDescription' => 'Track, manage, and view invoices for all your Portman Agro orders.',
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
        $totalOrderCount = method_exists($orders, 'total') ? (int) $orders->total() : $orders->count();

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

        $paymentTone = function (?string $paymentStatus): string {
            $normalized = strtolower(trim((string) $paymentStatus));
            return match ($normalized) {
                'paid', 'completed', 'success' => 'is-success',
                'failed', 'cancelled', 'canceled', 'declined' => 'is-danger',
                'refunded', 'partial' => 'is-neutral',
                default => 'is-warning',
            };
        };

        $formatAddress = function ($order): string {
            $street = trim(implode(', ', array_filter([
                trim((string) ($order->shipping_address_1 ?? '')),
                trim((string) ($order->shipping_address_2 ?? '')),
            ])));
            $cityZip = trim(implode(' ', array_filter([
                trim((string) ($order->shipping_city ?? '')),
                trim((string) ($order->shipping_postcode ?? '')),
            ])));
            $country = trim((string) ($order->shipping_country ?? ''));
            return trim(implode(', ', array_filter([$street, $cityZip, $country])));
        };
    @endphp

    <main class="cd-shell">
        <div class="wrap">
            <div class="cd-layout">
                @include('themes.default.customer.dashboard-sidebar')

                <div class="cd-main">
                    <!-- Page Banner -->
                    <section class="cd-welcome cd-welcome-compact" aria-label="Orders header">
                        <div class="cd-welcome-copy">
                            <span class="cd-welcome-badge">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                    <path d="M12 22V12" />
                                </svg>
                                Order History
                            </span>
                            <h1 class="cd-welcome-title">My Orders</h1>
                            <p class="cd-welcome-text">
                                Track, manage, and view invoices for all your Portman Agro purchases.
                            </p>
                        </div>
                        <div class="cd-welcome-actions co-banner-meta">
                            <span class="co-total-pill">
                                {{ number_format($totalOrderCount) }} {{ \Illuminate\Support\Str::plural('Order', $totalOrderCount) }}
                            </span>
                            <a href="{{ route('products') }}" class="cd-btn cd-btn-ghost">
                                Browse Shop
                            </a>
                        </div>
                    </section>

                    <!-- Orders Card -->
                    <section class="cd-card" aria-label="Order list">
                        @if ($orders->isNotEmpty())
                            <div class="cd-card-head co-card-head">
                                <div>
                                    <h2 class="cd-card-title">All Orders</h2>
                                    @if (method_exists($orders, 'firstItem') && $orders->firstItem())
                                        <p class="cd-card-sub">
                                            Showing {{ $orders->firstItem() }}&ndash;{{ $orders->lastItem() }} of {{ $orders->total() }} {{ \Illuminate\Support\Str::plural('order', $orders->total()) }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Desktop & Tablet Table -->
                            <div class="cd-table-wrap co-table-desktop">
                                <table class="cd-table">
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Date</th>
                                            <th>Shipping Address</th>
                                            <th>Total</th>
                                            <th>Payment</th>
                                            <th>Status</th>
                                            <th class="cd-col-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $order)
                                            @php
                                                $orderAmount = (float) (($order->final_amount ?? 0) > 0 ? $order->final_amount : ($order->total ?? 0));
                                                $shippingName = trim(($order->shipping_firstname ?? '') . ' ' . ($order->shipping_lastname ?? ''));
                                                $shippingAddr = $formatAddress($order);
                                                $payLabel = trim((string) ($order->payment_status ?? ''));
                                                if ($payLabel === '') {
                                                    $payLabel = 'Pending';
                                                }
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
                                                <td class="co-address-cell">
                                                    @if ($shippingName !== '')
                                                        <span class="co-addr-name">{{ $shippingName }}</span>
                                                    @endif
                                                    @if ($shippingAddr !== '')
                                                        <span class="co-addr-line" title="{{ $shippingAddr }}">{{ $shippingAddr }}</span>
                                                    @else
                                                        <span class="co-addr-line">—</span>
                                                    @endif
                                                </td>
                                                <td class="cd-amount-cell">৳{{ number_format($orderAmount, 2) }}</td>
                                                <td>
                                                    <span class="cd-status-pill {{ $paymentTone($payLabel) }}">
                                                        {{ ucfirst($payLabel) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="cd-status-pill {{ $statusTone((int) $order->status) }}">
                                                        {{ $order->status_name ?: 'Processing' }}
                                                    </span>
                                                </td>
                                                <td class="cd-col-end">
                                                    <div class="cd-row-actions">
                                                        <a href="{{ route('customer.orders.detail', $order->id) }}" class="cd-btn-sm">
                                                            View
                                                        </a>
                                                        <a href="{{ route('customer.invoice', $order->id) }}"
                                                            target="_blank" rel="noopener noreferrer"
                                                            class="co-invoice-btn"
                                                            title="Open invoice" aria-label="View invoice for order #{{ $order->id }}">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                                <polyline points="14 2 14 8 20 8" />
                                                                <line x1="16" y1="13" x2="8" y2="13" />
                                                                <line x1="16" y1="17" x2="8" y2="17" />
                                                            </svg>
                                                            <span>Invoice</span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Mobile Order Cards -->
                            <div class="co-cards-mobile">
                                @foreach ($orders as $order)
                                    @php
                                        $orderAmount = (float) (($order->final_amount ?? 0) > 0 ? $order->final_amount : ($order->total ?? 0));
                                        $shippingName = trim(($order->shipping_firstname ?? '') . ' ' . ($order->shipping_lastname ?? ''));
                                        $shippingAddr = $formatAddress($order);
                                        $payLabel = trim((string) ($order->payment_status ?? ''));
                                        if ($payLabel === '') {
                                            $payLabel = 'Pending';
                                        }
                                    @endphp
                                    <article class="co-mobile-card">
                                        <div class="co-mobile-top">
                                            <div>
                                                <a href="{{ route('customer.orders.detail', $order->id) }}" class="cd-order-id">#{{ $order->id }}</a>
                                                @if (!empty($order->invoice_no))
                                                    <span class="cd-order-inv">Inv {{ $order->invoice_no }}</span>
                                                @endif
                                            </div>
                                            <span class="cd-date-cell">{{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</span>
                                        </div>

                                        <div class="co-mobile-badges">
                                            <span class="cd-status-pill {{ $statusTone((int) $order->status) }}">
                                                {{ $order->status_name ?: 'Processing' }}
                                            </span>
                                            <span class="cd-status-pill {{ $paymentTone($payLabel) }}">
                                                Payment: {{ ucfirst($payLabel) }}
                                            </span>
                                        </div>

                                        @if ($shippingName !== '' || $shippingAddr !== '')
                                            <div class="co-mobile-addr">
                                                @if ($shippingName !== '')
                                                    <span class="co-addr-name">{{ $shippingName }}</span>
                                                @endif
                                                @if ($shippingAddr !== '')
                                                    <span class="co-addr-line">{{ $shippingAddr }}</span>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="co-mobile-total-row">
                                            <span class="co-mobile-total-label">Total Amount</span>
                                            <span class="cd-amount-cell">৳{{ number_format($orderAmount, 2) }}</span>
                                        </div>

                                        <div class="co-mobile-actions">
                                            <a href="{{ route('customer.orders.detail', $order->id) }}" class="cd-btn cd-btn-primary co-mobile-btn">
                                                View Details
                                            </a>
                                            <a href="{{ route('customer.invoice', $order->id) }}" target="_blank" rel="noopener noreferrer"
                                                class="cd-btn cd-btn-outline co-mobile-btn">
                                                Invoice
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            @if (method_exists($orders, 'hasPages') && $orders->hasPages())
                                @php
                                    $currentPage = $orders->currentPage();
                                    $lastPage = $orders->lastPage();
                                    $startPage = max(1, $currentPage - 2);
                                    $endPage = min($lastPage, $currentPage + 2);
                                @endphp
                                <nav class="co-pagination" aria-label="Orders pagination">
                                    @if ($orders->onFirstPage())
                                        <span class="co-page-link is-disabled" aria-disabled="true">&larr; Prev</span>
                                    @else
                                        <a href="{{ $orders->previousPageUrl() }}" class="co-page-link" rel="prev">&larr; Prev</a>
                                    @endif

                                    <div class="co-page-numbers">
                                        @if ($startPage > 1)
                                            <a href="{{ $orders->url(1) }}" class="co-page-num">1</a>
                                            @if ($startPage > 2)
                                                <span class="co-page-ellipsis">&hellip;</span>
                                            @endif
                                        @endif

                                        @for ($page = $startPage; $page <= $endPage; $page++)
                                            @if ($page === $currentPage)
                                                <span class="co-page-num is-active" aria-current="page">{{ $page }}</span>
                                            @else
                                                <a href="{{ $orders->url($page) }}" class="co-page-num">{{ $page }}</a>
                                            @endif
                                        @endfor

                                        @if ($endPage < $lastPage)
                                            @if ($endPage < $lastPage - 1)
                                                <span class="co-page-ellipsis">&hellip;</span>
                                            @endif
                                            <a href="{{ $orders->url($lastPage) }}" class="co-page-num">{{ $lastPage }}</a>
                                        @endif
                                    </div>

                                    @if ($orders->hasMorePages())
                                        <a href="{{ $orders->nextPageUrl() }}" class="co-page-link" rel="next">Next &rarr;</a>
                                    @else
                                        <span class="co-page-link is-disabled" aria-disabled="true">Next &rarr;</span>
                                    @endif
                                </nav>
                            @endif
                        @else
                            <div class="cd-empty">
                                <span class="cd-empty-icon" aria-hidden="true">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                        <path d="M3 6h18" />
                                        <path d="M16 10a4 4 0 0 1-8 0" />
                                    </svg>
                                </span>
                                <h2 class="cd-empty-title">No Orders Placed Yet</h2>
                                <p class="cd-empty-text">You haven't placed any orders with us yet. Explore our farm-fresh natural products to place your first order.</p>
                                <a href="{{ route('products') }}" class="cd-btn cd-btn-primary">Explore Products</a>
                            </div>
                        @endif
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
