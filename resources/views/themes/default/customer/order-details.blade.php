<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => 'Order #' . $order->id . ' Details | Portman Dairy & Agro',
        'seoDescription' => 'View order details, progress, payment breakdown, and shipping information for order #' . $order->id . '.',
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
        $orderStatusId = (int) $order->status;
        $orderStatusName = $order->orderStatus->name ?? ($order->status_name ?: 'Processing');
        $statusTone = match ($orderStatusId) {
            5 => 'is-success',
            2, 3, 15 => 'is-info',
            1 => 'is-warning',
            7, 8, 9, 10, 14, 16 => 'is-danger',
            11, 12, 13 => 'is-neutral',
            default => 'is-warning',
        };

        $payLabel = trim((string) ($order->payment_status ?? ''));
        if ($payLabel === '') {
            $payLabel = 'Pending';
        }
        $payLower = strtolower($payLabel);
        $paymentTone = match ($payLower) {
            'paid', 'completed', 'success' => 'is-success',
            'failed', 'cancelled', 'canceled', 'declined' => 'is-danger',
            'refunded', 'partial' => 'is-neutral',
            default => 'is-warning',
        };

        $isExceptionStatus = in_array($orderStatusId, [7, 8, 9, 10, 11, 12, 13, 14, 16], true);
        $progressStep = match ($orderStatusId) {
            1 => 1,
            2, 15 => 2,
            3 => 3,
            5 => 4,
            default => 1,
        };
        $progressSteps = [
            1 => ['label' => 'Order Placed', 'sub' => 'Pending confirmation'],
            2 => ['label' => 'Processing', 'sub' => 'Preparing your items'],
            3 => ['label' => 'Shipped', 'sub' => 'On the way to you'],
            4 => ['label' => 'Complete', 'sub' => 'Delivered successfully'],
        ];

        $subTotal = (float) ($order->subtotal ?? ($order->total ?? 0));
        $shippingCharge = (float) ($order->shipping_charge ?? 0);
        $discount = (float) ($order->discount ?? 0);
        $vat = (float) ($order->vat ?? 0);
        $finalAmount = (float) (($order->final_amount ?? 0) > 0 ? $order->final_amount : $subTotal);
        $txnCode = trim((string) ($order->PM_transaction_id ?? ($order->payment_transection_code ?? '')));

        $shipName = trim(($order->shipping_firstname ?: ($order->payment_firstname ?? '')) . ' ' . ($order->shipping_lastname ?: ($order->payment_lastname ?? '')));
        $shipPhone = trim((string) ($order->shipping_phone ?? ($order->payment_phone ?? ($order->telephone ?? ''))));
        $shipStreet = trim(implode(', ', array_filter([
            trim((string) ($order->shipping_address_1 ?: ($order->payment_address_1 ?? ''))),
            trim((string) ($order->shipping_address_2 ?: ($order->payment_address_2 ?? ''))),
        ])));
        $shipCityZip = trim(implode(', ', array_filter([
            trim((string) ($order->shipping_city ?: ($order->payment_city ?? ''))),
            trim((string) ($order->shipping_postcode ?: ($order->payment_postcode ?? ''))),
        ])));
        $shipCountry = trim((string) ($order->shipping_country ?: ($order->payment_country ?? '')));

        $billName = trim(($order->payment_firstname ?: ($order->firstname ?? '')) . ' ' . ($order->payment_lastname ?: ($order->lastname ?? '')));
        $billPhone = trim((string) ($order->payment_phone ?? ($order->telephone ?? '')));
        $billEmail = trim((string) ($order->payment_email ?? ($order->email ?? '')));
        $billStreet = trim(implode(', ', array_filter([
            trim((string) ($order->payment_address_1 ?? '')),
            trim((string) ($order->payment_address_2 ?? '')),
        ])));
        $billCityZip = trim(implode(', ', array_filter([
            trim((string) ($order->payment_city ?? '')),
            trim((string) ($order->payment_postcode ?? '')),
        ])));
        $billCountry = trim((string) ($order->payment_country ?? ''));
    @endphp

    <main class="cd-shell">
        <div class="wrap">
            <div class="cd-layout">
                @include('themes.default.customer.dashboard-sidebar')

                <div class="cd-main">
                    <!-- Top Toolbar -->
                    <div class="inv-toolbar">
                        <div class="inv-toolbar-left">
                            <a href="{{ route('customer.orders') }}" class="inv-back-link">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="19" y1="12" x2="5" y2="12" />
                                    <polyline points="12 19 5 12 12 5" />
                                </svg>
                                <span>Back to Orders</span>
                            </a>
                            <span class="inv-toolbar-sep" aria-hidden="true">/</span>
                            <span class="inv-toolbar-current">Order #{{ $order->id }}</span>
                        </div>
                        <div class="inv-toolbar-actions">
                            <a href="{{ route('customer.invoice', $order->id) }}" target="_blank" rel="noopener noreferrer"
                                class="cd-btn cd-btn-primary inv-action-btn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 6 2 18 2 18 9" />
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                    <rect x="6" y="14" width="12" height="8" />
                                </svg>
                                <span>View Invoice</span>
                            </a>
                        </div>
                    </div>

                    <!-- Order Hero Banner -->
                    <section class="cd-welcome cd-welcome-compact" aria-label="Order summary">
                        <div class="cd-welcome-copy">
                            <span class="cd-welcome-badge">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path d="m3.3 7 8.7 5 8.7-5" />
                                    <path d="M12 22V12" />
                                </svg>
                                Order Details
                            </span>
                            <h1 class="cd-welcome-title">Order #{{ $order->id }}</h1>
                            <p class="cd-welcome-text">
                                @if (!empty($order->invoice_no))
                                    Invoice #{{ $order->invoice_no }} &bull;
                                @endif
                                Placed on {{ $order->created_at ? $order->created_at->format('F d, Y \a\t h:i A') : 'N/A' }}
                            </p>
                        </div>
                        <div class="cod-hero-badges">
                            <span class="cd-status-pill cod-hero-pill {{ $statusTone }}">{{ $orderStatusName }}</span>
                            <span class="cd-status-pill cod-hero-pill {{ $paymentTone }}">Payment: {{ ucfirst($payLabel) }}</span>
                        </div>
                    </section>

                    <!-- Fulfillment Progress Section -->
                    <section class="cd-card" aria-label="Order status progress">
                        <div class="cd-card-head cod-card-head">
                            <div>
                                <h2 class="cd-card-title">Fulfillment &amp; Status</h2>
                                <p class="cd-card-sub">Current status: <strong>{{ $orderStatusName }}</strong></p>
                            </div>
                        </div>

                        @if ($isExceptionStatus)
                            <div class="cod-status-note {{ $statusTone }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                <span>This order is currently marked as <strong>{{ $orderStatusName }}</strong>. If you have any questions, please <a href="{{ url('/contact') }}">contact customer support</a>.</span>
                            </div>
                        @else
                            <ol class="cod-steps" aria-label="Order progress steps">
                                @foreach ($progressSteps as $stepNum => $step)
                                    @php
                                        $stepState = $stepNum < $progressStep ? 'is-done' : ($stepNum === $progressStep ? 'is-current' : 'is-upcoming');
                                    @endphp
                                    <li class="cod-step {{ $stepState }}">
                                        <span class="cod-step-dot" aria-hidden="true">
                                            @if ($stepNum < $progressStep || $progressStep === 4)
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            @else
                                                {{ $stepNum }}
                                            @endif
                                        </span>
                                        <div class="cod-step-copy">
                                            <strong class="cod-step-label">{{ $step['label'] }}</strong>
                                            <span class="cod-step-sub">{{ $step['sub'] }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </section>

                    <!-- Main Two-Column Details Grid -->
                    <div class="cod-grid">
                        <!-- Left Column: Items & Notes -->
                        <div class="cod-col-main">
                            <section class="cd-card" aria-label="Order items">
                                <div class="cd-card-head cod-card-head">
                                    <div>
                                        <h2 class="cd-card-title">Order Items</h2>
                                        <p class="cd-card-sub">
                                            {{ $orderItems->count() }} {{ \Illuminate\Support\Str::plural('item', $orderItems->count()) }} in this order
                                        </p>
                                    </div>
                                </div>

                                <div class="inv-table-wrap">
                                    <table class="inv-items-table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th class="inv-col-center">Unit Price</th>
                                                <th class="inv-col-center">Qty</th>
                                                <th class="inv-col-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($orderItems as $item)
                                                @php
                                                    $itemImage = $item->product->main_image ?? ($item->product->image ?? '');
                                                    $itemName = $item->product->name ?? ($item->name ?? 'Product #' . $item->product_id);
                                                    $itemModel = $item->product->model ?? ($item->model ?? '');
                                                    $itemUnit = (float) ($item->price ?? 0);
                                                    $itemQty = (int) ($item->quantity ?? 1);
                                                    $itemTotal = (float) ($item->final_price ?? ($item->total_price ?? ($itemUnit * $itemQty)));
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="inv-product-cell">
                                                            <div class="inv-product-thumb">
                                                                @if (!empty($itemImage))
                                                                    <img src="{{ getImageUrl($itemImage) }}" alt="{{ $itemName }}">
                                                                @else
                                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#8b9c8e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                                                    </svg>
                                                                @endif
                                                            </div>
                                                            <div class="inv-product-meta">
                                                                <span class="inv-product-name">{{ $itemName }}</span>
                                                                @if ($itemModel !== '')
                                                                    <span class="inv-product-model">Model: {{ $itemModel }}</span>
                                                                @endif
                                                                @if ($item->options && $item->options->count() > 0)
                                                                    <div class="inv-product-opts">
                                                                        @foreach ($item->options as $opt)
                                                                            <span class="inv-opt-chip">{{ ucfirst($opt->name) }}: {{ $opt->value }}</span>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="inv-col-center inv-num">৳{{ number_format($itemUnit, 2) }}</td>
                                                    <td class="inv-col-center inv-qty">{{ $itemQty }}</td>
                                                    <td class="inv-col-end inv-line-total">৳{{ number_format($itemTotal, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="inv-empty-items">No line items recorded for this order.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </section>

                            @if (!empty($order->comment))
                                <section class="cd-card" aria-label="Order notes">
                                    <h2 class="inv-section-label">Order Notes</h2>
                                    <p class="inv-notes-text">{{ $order->comment }}</p>
                                </section>
                            @endif
                        </div>

                        <!-- Right Column: Payment & Addresses -->
                        <div class="cod-col-side">
                            <section class="cd-card" aria-label="Payment details">
                                <div class="cd-card-head cod-card-head">
                                    <h2 class="cd-card-title">Payment Summary</h2>
                                </div>

                                <div class="cod-pay-info">
                                    <div class="cod-kv-row">
                                        <span>Payment Status</span>
                                        <span class="cd-status-pill {{ $paymentTone }}">{{ ucfirst($payLabel) }}</span>
                                    </div>
                                    @if (!empty($order->payment_method))
                                        <div class="cod-kv-row">
                                            <span>Method</span>
                                            <strong>{{ $order->payment_method }}</strong>
                                        </div>
                                    @endif
                                    @if ($txnCode !== '')
                                        <div class="cod-kv-row">
                                            <span>Transaction ID</span>
                                            <strong class="cod-break">{{ $txnCode }}</strong>
                                        </div>
                                    @endif
                                </div>

                                <div class="cod-breakdown">
                                    <div class="inv-total-row">
                                        <span>Subtotal</span>
                                        <span class="inv-num">৳{{ number_format($subTotal, 2) }}</span>
                                    </div>
                                    <div class="inv-total-row">
                                        <span>Shipping Cost</span>
                                        <span class="inv-num">
                                            @if ($shippingCharge > 0)
                                                ৳{{ number_format($shippingCharge, 2) }}
                                            @else
                                                <strong class="inv-free">Free</strong>
                                            @endif
                                        </span>
                                    </div>
                                    @if ($discount > 0)
                                        <div class="inv-total-row inv-discount-row">
                                            <span>Discount</span>
                                            <span class="inv-num">-৳{{ number_format($discount, 2) }}</span>
                                        </div>
                                    @endif
                                    @if ($vat > 0)
                                        <div class="inv-total-row">
                                            <span>VAT / Tax</span>
                                            <span class="inv-num">৳{{ number_format($vat, 2) }}</span>
                                        </div>
                                    @endif
                                    <div class="inv-grand-row">
                                        <span>Total</span>
                                        <span>৳{{ number_format($finalAmount, 2) }}</span>
                                    </div>
                                </div>
                            </section>

                            <section class="cd-card" aria-label="Shipping address">
                                <h2 class="inv-section-label">Shipping Address</h2>
                                <p class="inv-party-name">{{ $shipName !== '' ? $shipName : 'Customer' }}</p>
                                @if ($shipStreet !== '')
                                    <p class="inv-party-line">{{ $shipStreet }}</p>
                                @endif
                                @if ($shipCityZip !== '')
                                    <p class="inv-party-line">{{ $shipCityZip }}</p>
                                @endif
                                @if ($shipCountry !== '')
                                    <p class="inv-party-line">{{ $shipCountry }}</p>
                                @endif
                                @if ($shipPhone !== '')
                                    <p class="inv-party-line"><strong>Phone:</strong> {{ $shipPhone }}</p>
                                @endif
                                @if (!empty($order->shipping_method))
                                    <p class="inv-party-line"><strong>Method:</strong> {{ $order->shipping_method }}</p>
                                @endif
                            </section>

                            <section class="cd-card" aria-label="Billing address">
                                <h2 class="inv-section-label">Billing Address</h2>
                                <p class="inv-party-name">{{ $billName !== '' ? $billName : 'Customer' }}</p>
                                @if ($billStreet !== '')
                                    <p class="inv-party-line">{{ $billStreet }}</p>
                                @endif
                                @if ($billCityZip !== '')
                                    <p class="inv-party-line">{{ $billCityZip }}</p>
                                @endif
                                @if ($billCountry !== '')
                                    <p class="inv-party-line">{{ $billCountry }}</p>
                                @endif
                                @if ($billPhone !== '')
                                    <p class="inv-party-line"><strong>Phone:</strong> {{ $billPhone }}</p>
                                @endif
                                @if ($billEmail !== '')
                                    <p class="inv-party-line"><strong>Email:</strong> {{ $billEmail }}</p>
                                @endif
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="ftr">
        @include('themes.default.partials.footer')
    </div>
</body>

</html>
