<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $invSettings = $settings ?? \App\Models\Setting::allCached();
        $brandName = trim((string) ($invSettings['brand_name'] ?? 'Portman Dairy & Agro')) ?: 'Portman Dairy & Agro';
        $invoiceNumber = $order->invoice_no ?: $order->id;
    @endphp
    @include('themes.default.partials.seo_meta', [
        'seoTitle' => 'Invoice #' . $invoiceNumber . ' | ' . $brandName,
        'seoDescription' => 'Order invoice #' . $invoiceNumber . ' from ' . $brandName . '.',
    ])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('themes/default/assets/css/portman-template.css') }}">
    <link rel="icon" href="{{ getImageUrl($invSettings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/x-icon">
</head>

<body class="cd-body inv-body">
    <div id="hdr" class="no-print">
        @include('themes.default.partials.header')
    </div>

    @php
        $paymentStatusRaw = strtolower(trim((string) ($order->payment_status ?? 'pending')));
        $isPaid = in_array($paymentStatusRaw, ['paid', 'completed', 'success'], true) || (int) $order->status === 5;
        $isFailed = in_array($paymentStatusRaw, ['failed', 'cancelled', 'canceled', 'declined'], true);

        if ($isPaid) {
            $payBadgeClass = 'is-success';
            $payBadgeText = 'PAID';
        } elseif ($isFailed) {
            $payBadgeClass = 'is-danger';
            $payBadgeText = strtoupper($order->payment_status ?: 'FAILED');
        } else {
            $payBadgeClass = 'is-warning';
            $payBadgeText = strtoupper($order->payment_status ?: 'UNPAID');
        }

        $orderStatusName = $order->orderStatus->name ?? ($order->status_name ?: 'Processing');
        $statusTone = match ((int) $order->status) {
            5 => 'is-success',
            2, 3, 15 => 'is-info',
            1 => 'is-warning',
            7, 8, 9, 10, 14, 16 => 'is-danger',
            11, 12, 13 => 'is-neutral',
            default => 'is-warning',
        };

        $txnCode = trim((string) ($order->PM_transaction_id ?? ($order->payment_transection_code ?? '')));

        $billName = trim(($order->payment_firstname ?? '') . ' ' . ($order->payment_lastname ?? ''));
        if ($billName === '') {
            $billName = trim(($order->firstname ?? '') . ' ' . ($order->lastname ?? ''));
        }
        $billPhone = trim((string) ($order->payment_phone ?? ($order->telephone ?? '')));
        $billEmail = trim((string) ($order->payment_email ?? ($order->email ?? '')));
        $billAddress = trim(implode(', ', array_filter([
            trim((string) ($order->payment_address_1 ?? '')),
            trim((string) ($order->payment_address_2 ?? '')),
            trim((string) ($order->payment_city ?? '')),
            trim((string) ($order->payment_postcode ?? '')),
            trim((string) ($order->payment_country ?? '')),
        ])));

        $shipName = trim(($order->shipping_firstname ?: ($order->payment_firstname ?? '')) . ' ' . ($order->shipping_lastname ?: ($order->payment_lastname ?? '')));
        $shipPhone = trim((string) ($order->shipping_phone ?? ($order->payment_phone ?? ($order->telephone ?? ''))));
        $shipAddress = trim(implode(', ', array_filter([
            trim((string) ($order->shipping_address_1 ?: ($order->payment_address_1 ?? ''))),
            trim((string) ($order->shipping_address_2 ?: ($order->payment_address_2 ?? ''))),
            trim((string) ($order->shipping_city ?: ($order->payment_city ?? ''))),
            trim((string) ($order->shipping_postcode ?: ($order->payment_postcode ?? ''))),
            trim((string) ($order->shipping_country ?: ($order->payment_country ?? ''))),
        ])));

        $subTotal = (float) ($order->total ?? 0);
        $discount = (float) ($order->discount ?? 0);
        $shippingCharge = (float) ($order->shipping_charge ?? 0);
        $vat = (float) ($order->vat ?? 0);
        $finalAmount = (float) (($order->final_amount ?? 0) > 0 ? $order->final_amount : $subTotal);
    @endphp

    <main class="cd-shell inv-shell">
        <div class="wrap">
            <div class="cd-layout inv-layout">
                <div class="no-print">
                    @include('themes.default.customer.dashboard-sidebar')
                </div>

                <div class="cd-main inv-main">
                    <!-- Screen-only Top Action Bar -->
                    <div class="inv-toolbar no-print">
                        <div class="inv-toolbar-left">
                            <a href="{{ route('customer.orders') }}" class="inv-back-link">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="19" y1="12" x2="5" y2="12" />
                                    <polyline points="12 19 5 12 12 5" />
                                </svg>
                                <span>Back to Orders</span>
                            </a>
                            <span class="inv-toolbar-sep" aria-hidden="true">/</span>
                            <span class="inv-toolbar-current">Invoice #{{ $invoiceNumber }}</span>
                        </div>
                        <div class="inv-toolbar-actions">
                            <a href="{{ route('customer.orders.detail', $order->id) }}" class="cd-btn cd-btn-outline inv-action-btn">
                                Order Details
                            </a>
                            <button type="button" onclick="window.print()" class="cd-btn cd-btn-primary inv-action-btn inv-print-btn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 6 2 18 2 18 9" />
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                    <rect x="6" y="14" width="12" height="8" />
                                </svg>
                                <span>Print Invoice</span>
                            </button>
                        </div>
                    </div>

                    <!-- Printable Invoice Sheet -->
                    <article class="inv-sheet" aria-label="Invoice #{{ $invoiceNumber }}">
                        <table class="inv-master-table">
                            <thead>
                                <tr>
                                    <th>
                                        <header class="inv-header">
                                            <div class="inv-brand">
                                                @if (!empty($invSettings['store_logo']))
                                                    <img src="{{ getImageUrl($invSettings['store_logo']) }}"
                                                        alt="{{ $brandName }}" class="inv-logo">
                                                @else
                                                    <span class="inv-brand-name">{{ $brandName }}</span>
                                                @endif

                                                <div class="inv-business-info">
                                                    @if (!empty($invSettings['address']))
                                                        <p>{{ $invSettings['address'] }}</p>
                                                    @endif
                                                    <p class="inv-business-contact">
                                                        @if (!empty($invSettings['phone']))
                                                            <span>{{ $invSettings['phone'] }}</span>
                                                        @endif
                                                        @if (!empty($invSettings['phone']) && !empty($invSettings['email']))
                                                            <span aria-hidden="true">&bull;</span>
                                                        @endif
                                                        @if (!empty($invSettings['email']))
                                                            <span>{{ $invSettings['email'] }}</span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="inv-header-right">
                                                <p class="inv-doc-label">INVOICE</p>
                                                <span class="cd-status-pill inv-pay-badge {{ $payBadgeClass }}">
                                                    {{ $payBadgeText }}
                                                </span>
                                                @if (!empty($order->payment_method))
                                                    <p class="inv-pay-meta"><strong>Method:</strong> {{ $order->payment_method }}</p>
                                                @endif
                                                @if ($txnCode !== '')
                                                    <p class="inv-pay-meta"><strong>Txn:</strong> {{ $txnCode }}</p>
                                                @endif
                                            </div>
                                        </header>
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>
                                        <!-- Metadata Strip -->
                                        <section class="inv-meta-grid inv-avoid-break" aria-label="Invoice metadata">
                                            <div class="inv-meta-item">
                                                <span class="inv-meta-label">Invoice Number</span>
                                                <span class="inv-meta-value">#{{ $invoiceNumber }}</span>
                                            </div>
                                            <div class="inv-meta-item">
                                                <span class="inv-meta-label">Order ID</span>
                                                <span class="inv-meta-value">#{{ $order->id }}</span>
                                            </div>
                                            <div class="inv-meta-item">
                                                <span class="inv-meta-label">Issued Date</span>
                                                <span class="inv-meta-value">
                                                    {{ $order->created_at ? $order->created_at->format('d M, Y') : 'N/A' }}
                                                </span>
                                            </div>
                                            <div class="inv-meta-item">
                                                <span class="inv-meta-label">Order Status</span>
                                                <span class="cd-status-pill {{ $statusTone }}">{{ $orderStatusName }}</span>
                                            </div>
                                        </section>

                                        <!-- Billed To / Shipped To -->
                                        <section class="inv-address-grid inv-avoid-break" aria-label="Billing and shipping addresses">
                                            <div class="inv-address-card">
                                                <h2 class="inv-section-label">Billed To</h2>
                                                <p class="inv-party-name">{{ $billName !== '' ? $billName : 'Customer' }}</p>
                                                @if ($billPhone !== '')
                                                    <p class="inv-party-line">{{ $billPhone }}</p>
                                                @endif
                                                @if ($billEmail !== '')
                                                    <p class="inv-party-line">{{ $billEmail }}</p>
                                                @endif
                                                @if ($billAddress !== '')
                                                    <p class="inv-party-line">{{ $billAddress }}</p>
                                                @endif
                                            </div>

                                            <div class="inv-address-card">
                                                <h2 class="inv-section-label">Shipped To</h2>
                                                <p class="inv-party-name">{{ $shipName !== '' ? $shipName : ($billName !== '' ? $billName : 'Customer') }}</p>
                                                @if ($shipPhone !== '')
                                                    <p class="inv-party-line">{{ $shipPhone }}</p>
                                                @endif
                                                @if (!empty($order->shipping_method))
                                                    <p class="inv-party-line"><strong>Method:</strong> {{ $order->shipping_method }}</p>
                                                @endif
                                                @if ($shipAddress !== '')
                                                    <p class="inv-party-line">{{ $shipAddress }}</p>
                                                @endif
                                            </div>
                                        </section>

                                        <!-- Order Items Table -->
                                        <section class="inv-items-section" aria-label="Order items">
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
                                                                $itemImage = $item->product->main_image
                                                                    ?? ($item->product->image
                                                                    ?? ($item->product && $item->product->images ? $item->product->images->first()?->image : null));
                                                                $itemName = $item->product->name ?? ($item->name ?? 'Product #' . $item->product_id);
                                                                $itemModel = $item->product->model ?? ($item->model ?? '');
                                                                $itemUnit = (float) ($item->price ?? 0);
                                                                $itemQty = (int) ($item->quantity ?? 1);
                                                                $itemTotal = (float) ($item->final_price ?? ($item->total_price ?? ($itemUnit * $itemQty)));
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    <div class="inv-product-cell">
                                                                        @if (!empty($itemImage))
                                                                            <div class="inv-product-thumb">
                                                                                <img src="{{ getImageUrl($itemImage) }}" alt="{{ $itemName }}">
                                                                            </div>
                                                                        @endif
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

                                        <!-- Notes & Totals -->
                                        <section class="inv-summary-grid inv-avoid-break" aria-label="Invoice totals">
                                            <div class="inv-notes-col">
                                                @if (!empty($order->comment))
                                                    <div class="inv-notes-box">
                                                        <h2 class="inv-section-label">Order Notes</h2>
                                                        <p class="inv-notes-text">{{ $order->comment }}</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="inv-totals-box">
                                                <div class="inv-total-row">
                                                    <span>Subtotal</span>
                                                    <span class="inv-num">৳{{ number_format($subTotal, 2) }}</span>
                                                </div>

                                                @if ($discount > 0)
                                                    <div class="inv-total-row inv-discount-row">
                                                        <span>Discount</span>
                                                        <span class="inv-num">-৳{{ number_format($discount, 2) }}</span>
                                                    </div>
                                                @endif

                                                <div class="inv-total-row">
                                                    <span>Shipping</span>
                                                    <span class="inv-num">
                                                        @if ($shippingCharge > 0)
                                                            ৳{{ number_format($shippingCharge, 2) }}
                                                        @else
                                                            <strong class="inv-free">Free</strong>
                                                        @endif
                                                    </span>
                                                </div>

                                                @if ($vat > 0)
                                                    <div class="inv-total-row">
                                                        <span>VAT / Tax</span>
                                                        <span class="inv-num">৳{{ number_format($vat, 2) }}</span>
                                                    </div>
                                                @endif

                                                <div class="inv-grand-row">
                                                    <span>Total Amount</span>
                                                    <span>৳{{ number_format($finalAmount, 2) }}</span>
                                                </div>
                                            </div>
                                        </section>

                                        <!-- Footer Thank You Note -->
                                        <footer class="inv-footer inv-avoid-break">
                                            <p class="inv-footer-thanks">Thank you for shopping with {{ $brandName }}!</p>
                                            <p class="inv-footer-contact">
                                                Questions about this invoice? Contact us at
                                                <strong>{{ $invSettings['email'] ?? 'info@portmanagro.com' }}</strong>@if (!empty($invSettings['phone'])) or call <strong>{{ $invSettings['phone'] }}</strong>@endif.
                                            </p>
                                        </footer>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </article>

                    <!-- Screen-only Bottom Print Bar -->
                    <div class="inv-bottom-actions no-print">
                        <a href="{{ route('customer.orders') }}" class="cd-btn cd-btn-outline">
                            &larr; Back to Orders
                        </a>
                        <button type="button" onclick="window.print()" class="cd-btn cd-btn-primary inv-print-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 6 2 18 2 18 9" />
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                <rect x="6" y="14" width="12" height="8" />
                            </svg>
                            <span>Print Invoice</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="ftr" class="no-print">
        @include('themes.default.partials.footer')
    </div>
</body>

</html>
