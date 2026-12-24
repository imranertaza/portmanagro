<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @include('themes.default.partials.seo_meta', ['seoPagePrefix' => 'Order Confirmation'])
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('themes/default/assets/css/portman-template.css') }}">
  <link rel="icon" href="{{ getImageUrl($settings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/x-icon">
  <script src="{{ asset('themes/default/assets/portmanagro/js/header.js') }}" defer></script>
  <style>
    @media (max-width: 1100px) {
      .two {
        grid-template-columns: minmax(0, 1fr);
      }
    }

    @media (max-width: 768px) {
      .page {
        padding: 28px 0 56px !important;
      }

      .confirm-hero {
        flex-direction: column;
        align-items: flex-start !important;
        padding: 24px 20px !important;
      }

      .confirm-hero > div:first-child {
        width: 100%;
        min-width: 0;
        align-items: flex-start !important;
        gap: 14px !important;
      }

      .confirm-hero > div:first-child > div {
        min-width: 0;
      }

      .confirm-hero h2 {
        font-size: 21px !important;
        overflow-wrap: anywhere;
      }

      .confirm-hero p,
      .confirm-details-grid,
      .confirm-details-grid > div,
      .box2 .r > span:last-child {
        min-width: 0;
        overflow-wrap: anywhere;
      }

      .confirm-hero-actions {
        width: 100%;
      }

      .confirm-hero-actions .btn {
        flex: 1;
        text-align: center;
        justify-content: center;
      }

      .confirm-details-grid {
        grid-template-columns: 1fr !important;
      }

      .confirm-main-col > div {
        padding: 20px !important;
      }

      .box2 {
        position: static !important;
      }
    }

    @media (max-width: 600px) {
      .tbl {
        min-width: 0 !important;
      }

      .tbl .pn {
        min-width: 0;
      }
    }

    @media (max-width: 480px) {
      .pagehead {
        padding: 28px 0;
      }

      .pagehead h1 {
        font-size: 30px;
      }

      .confirm-hero {
        padding: 20px 16px !important;
        gap: 18px !important;
      }

      .confirm-hero-actions {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr);
        gap: 10px !important;
      }

      .confirm-hero-actions .btn {
        width: 100%;
      }

      .confirm-main-col > div {
        padding: 16px !important;
      }

      .confirm-details-grid > div {
        padding: 16px !important;
      }
    }

    @media print {
      #hdr, #ftr, .topbar, .pagehead .crumb, .confirm-hero-actions, .box2 .btn, .print-btn {
        display: none !important;
      }
      .pagehead {
        padding: 10px 0 !important;
      }
      .page {
        padding: 10px 0 !important;
      }
      .two {
        display: block !important;
      }
      .box2 {
        margin-top: 24px !important;
        position: static !important;
      }
    }
  </style>
</head>

<body data-pg="order-confirm">
  <div id="hdr">
    @include('themes.default.partials.header')
  </div>

  <div class="pagehead">
    <div class="wrap">
      <h1 id="title">Order Confirmation</h1>
      <p class="crumb">
        <a href="{{ url('/') }}">Home</a> / 
        <a href="{{ route('checkout') }}">Checkout</a> / 
        Confirmation
      </p>
    </div>
  </div>

  <main class="page" style="padding: 40px 0 80px;">
    <div class="wrap">
      @if(!$order)
        <!-- No Order Found State -->
        <div class="ok" style="max-width: 600px; margin: 40px auto; background: #fff; padding: 48px 24px; border-radius: 18px; border: 1.5px solid var(--line); text-align: center;">
          <div style="width: 72px; height: 72px; margin: 0 auto 20px; border-radius: 50%; background: #fee2e2; display: flex; align-items: center; justify-content: center; color: #dc2626;">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
          </div>
          <h2 style="font-size: 26px; font-weight: 700; margin-bottom: 10px; color: var(--ink);">No Order Found</h2>
          <p style="color: var(--muted); font-size: 15px; margin-bottom: 26px; max-width: 440px; margin-left: auto; margin-right: auto; line-height: 1.5;">
            We couldn't locate any recent order details for this session. If you have recently placed an order, please check your confirmation email or order history.
          </p>
          <a class="btn primary" href="{{ route('shop') }}">Continue Shopping</a>
        </div>
      @else
        <!-- Hero Confirmation Banner -->
        <div class="confirm-hero" style="background: var(--mint); border: 1.5px solid var(--line); border-radius: 18px; padding: 30px 36px; margin-bottom: 36px; display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap;">
          <div style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 64px; height: 64px; border-radius: 50%; background: var(--green); display: flex; align-items: center; justify-content: center; color: #fff; flex-shrink: 0; box-shadow: 0 4px 14px rgba(46, 158, 79, 0.25);">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
            <div>
              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 4px;">
                <h2 style="font-size: 24px; font-weight: 800; color: var(--ink); margin: 0;">Thank you! Your order is placed.</h2>
                <span style="display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: rgba(46, 158, 79, 0.15); color: var(--green-d);">
                  {{ $order->status_name ?: ($order->orderStatus->name ?? 'Pending') }}
                </span>
              </div>
              <p style="color: var(--muted); font-size: 15px; margin: 0;">
                Order number <strong>#{{ $order->invoice_no ?: $order->id }}</strong>. A confirmation has been sent to <strong>{{ $order->email }}</strong>.
              </p>
            </div>
          </div>
          <div class="confirm-hero-actions" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <button type="button" class="btn print-btn" style="border: 2px solid var(--line); background: #fff; padding: 12px 22px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;" onclick="window.print()">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
              </svg>
              Print Receipt
            </button>
            <a href="{{ route('shop') }}" class="btn primary" style="padding: 12px 24px; font-size: 14px; font-weight: 700;">
              Continue Shopping
            </a>
          </div>
        </div>

        <!-- 2-Column Order Details Section -->
        <div class="two">
          <!-- Left Column: Items & Customer Details -->
          <div class="confirm-main-col">
            <!-- Ordered Products Card -->
            <div style="border: 1px solid var(--line); border-radius: 18px; padding: 26px; background: #fff; margin-bottom: 28px;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 2px solid var(--line); flex-wrap: wrap; gap: 8px;">
                <h3 style="font-size: 18px; font-weight: 700; margin: 0; color: var(--ink);">
                  Order Items ({{ $order->items ? $order->items->count() : 0 }})
                </h3>
                <span style="font-size: 13px; color: var(--muted);">
                  Placed on {{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : date('d M Y') }}
                </span>
              </div>

              <div style="overflow-x: auto;">
                <table class="tbl" style="margin: 0; min-width: 500px;">
                  <thead>
                    <tr>
                      <th style="padding-left: 0;">Product</th>
                      <th style="text-align: center;">Price</th>
                      <th style="text-align: center;">Quantity</th>
                      <th style="text-align: right; padding-right: 0;">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($order->items as $item)
                      @php
                        $prod = $item->product;
                        $prodName = $prod->name ?? ($item->name ?? 'Product');
                        $prodImg = null;
                        if ($prod) {
                          $rawImg = $prod->main_image ?: $prod->image;
                          if (!empty($rawImg)) {
                            if (str_starts_with($rawImg, 'http://') || str_starts_with($rawImg, 'https://')) {
                              $prodImg = $rawImg;
                            } elseif (file_exists(public_path('storage/' . $rawImg))) {
                              $prodImg = asset('storage/' . $rawImg);
                            } elseif (file_exists(public_path($rawImg))) {
                              $prodImg = asset($rawImg);
                            } else {
                              $prodImg = asset('storage/' . $rawImg);
                            }
                          }
                        }
                        $itemTotal = (float)($item->final_price ?? ($item->price * $item->quantity));
                      @endphp
                      <tr>
                        <td style="padding-left: 0;">
                          <div class="pn">
                            <div style="width: 56px; height: 56px; border-radius: 10px; border: 1px solid var(--line); background: #fdfdfd; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                              @if($prodImg)
                                <img src="{{ $prodImg }}" alt="{{ $prodName }}" style="max-width: 100%; max-height: 100%; object-fit: contain;" onerror="this.style.display='none';">
                              @else
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="1.5">
                                  <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                  <line x1="8" y1="21" x2="16" y2="21"></line>
                                  <line x1="12" y1="17" x2="12" y2="21"></line>
                                </svg>
                              @endif
                            </div>
                            <div>
                              <div style="font-weight: 600; color: var(--ink);">{{ $prodName }}</div>
                              @if(!empty($item->options) && count($item->options) > 0)
                                <div style="font-size: 12px; color: var(--muted); margin-top: 3px;">
                                  @foreach($item->options as $opt)
                                    <span>{{ $opt->name }}: <strong>{{ $opt->value }}</strong>{{ !$loop->last ? ' | ' : '' }}</span>
                                  @endforeach
                                </div>
                              @endif
                            </div>
                          </div>
                        </td>
                        <td style="text-align: center; color: var(--muted);">৳{{ number_format((float)$item->price, 2) }}</td>
                        <td style="text-align: center; font-weight: 600;">{{ $item->quantity }}</td>
                        <td style="text-align: right; padding-right: 0; font-weight: 700; color: var(--ink);">৳{{ number_format($itemTotal, 2) }}</td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="4" style="text-align: center; color: var(--muted); padding: 20px;">No items found in this order.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Customer & Delivery Details Grid -->
            <div style="border: 1px solid var(--line); border-radius: 18px; padding: 26px; background: #fff; margin-bottom: 28px;">
              <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 2px solid var(--line); color: var(--ink);">
                Delivery &amp; Customer Information
              </h3>

              <div class="confirm-details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <!-- Delivery Address -->
                <div style="background: var(--mint); padding: 20px; border-radius: 14px; border: 1px solid var(--line);">
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: var(--green-d); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                      <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    Delivery Address
                  </div>
                  <div style="font-weight: 700; color: var(--ink); margin-bottom: 4px; font-size: 15px;">
                    {{ trim(($order->shipping_firstname ?? '') . ' ' . ($order->shipping_lastname ?? '')) ?: trim(($order->firstname ?? '') . ' ' . ($order->lastname ?? '')) }}
                  </div>
                  <div style="color: var(--ink); font-size: 14px; line-height: 1.6;">
                    {{ $order->shipping_address_1 ?: $order->payment_address_1 }}
                    @if(!empty($order->shipping_address_2 ?: $order->payment_address_2))
                      <br>{{ $order->shipping_address_2 ?: $order->payment_address_2 }}
                    @endif
                    @php
                      $confirmPostcode = trim((string) ($order->shipping_postcode ?: $order->payment_postcode));
                    @endphp
                    <br>{{ $order->shipping_city ?: $order->payment_city }}{{ $confirmPostcode !== '' ? ', ' . $confirmPostcode : '' }}
                    <br>{{ $order->shipping_country ?: $order->payment_country }}
                  </div>
                  <div style="font-size: 13.5px; color: var(--muted); margin-top: 10px; padding-top: 8px; border-top: 1px dashed rgba(0,0,0,0.1);">
                    Phone: <strong style="color: var(--ink);">{{ $order->shipping_phone ?: ($order->telephone ?: $order->payment_phone) }}</strong>
                  </div>
                </div>

                <!-- Customer Information -->
                <div style="background: var(--mint); padding: 20px; border-radius: 14px; border: 1px solid var(--line);">
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: var(--green-d); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                      <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Customer Details
                  </div>
                  <div style="font-weight: 700; color: var(--ink); margin-bottom: 4px; font-size: 15px;">
                    {{ trim(($order->firstname ?? '') . ' ' . ($order->lastname ?? '')) ?: 'Customer' }}
                  </div>
                  <div style="color: var(--ink); font-size: 14px; line-height: 1.6;">
                    Email: <strong>{{ $order->email }}</strong>
                    <br>Phone: <strong>{{ $order->telephone ?: $order->payment_phone }}</strong>
                    <br>Shipping: <strong>{{ $order->shipping_method }}</strong>
                    <br>Payment: <strong>{{ $order->payment_method }}</strong>
                  </div>
                  <div style="font-size: 13.5px; color: var(--muted); margin-top: 10px; padding-top: 8px; border-top: 1px dashed rgba(0,0,0,0.1);">
                    Payment Status: <strong style="color: var(--green-d);">{{ $order->payment_status }}</strong>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Order Summary (box2) -->
          <div class="box2" style="position: sticky; top: 100px;">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 16px; color: var(--ink);">Order Summary</h3>

            <div class="r">
              <span style="color: var(--muted);">Order Number</span>
              <span style="font-weight: 600;">#{{ $order->invoice_no ?: $order->id }}</span>
            </div>
            <div class="r">
              <span style="color: var(--muted);">Order Status</span>
              <span style="font-weight: 600; color: var(--green);">{{ $order->status_name ?: ($order->orderStatus->name ?? 'Pending') }}</span>
            </div>
            <div class="r">
              <span style="color: var(--muted);">Payment Method</span>
              <span style="font-weight: 600;">{{ $order->payment_method }}</span>
            </div>
            <div class="r">
              <span style="color: var(--muted);">Payment Status</span>
              <span style="font-weight: 600;">{{ $order->payment_status }}</span>
            </div>

            <div style="border-top: 1px solid var(--line); margin: 12px 0 6px;"></div>

            <div class="r">
              <span style="color: var(--muted);">Subtotal</span>
              <span style="font-weight: 600;">৳{{ number_format((float)$order->total, 2) }}</span>
            </div>

            <div class="r">
              <span style="color: var(--muted);">Shipping</span>
              <span style="font-weight: 600;">
                {{ (float)$order->shipping_charge > 0 ? '৳' . number_format((float)$order->shipping_charge, 2) : 'Free' }}
              </span>
            </div>

            @if((float)$order->discount > 0)
              <div class="r">
                <span style="color: var(--muted);">Discount</span>
                <span style="font-weight: 600; color: var(--green);">-৳{{ number_format((float)$order->discount, 2) }}</span>
              </div>
            @endif

            @if((float)$order->vat > 0)
              <div class="r">
                <span style="color: var(--muted);">VAT / Tax</span>
                <span style="font-weight: 600;">৳{{ number_format((float)$order->vat, 2) }}</span>
              </div>
            @endif

            <div class="r t" style="margin-top: 10px; padding-top: 14px; font-size: 20px;">
              <span>Grand Total</span>
              <span style="color: var(--green);">৳{{ number_format((float)$order->final_amount, 2) }}</span>
            </div>

            @if(auth()->guard('customer')->check())
              <a href="{{ route('customer.orders.detail', $order->id) }}" class="btn" style="width: 100%; text-align: center; margin-top: 16px; border: 2px solid var(--green); color: var(--green); font-weight: 700; background: #fff;">
                View Order Details
              </a>
            @endif

            <a href="{{ route('shop') }}" class="btn primary" style="width: 100%; text-align: center; margin-top: 10px;">
              Continue Shopping
            </a>
          </div>
        </div>
      @endif
    </div>
  </main>

  <div id="ftr">
    @include('themes.default.partials.footer')
  </div>

  @if($order)
    <script>
      (function () {
        try {
          localStorage.removeItem('pcart');
          localStorage.removeItem('pcart_options');
          sessionStorage.removeItem('checkout_synced_hash');
          const countEl = document.getElementById('count');
          if (countEl) countEl.textContent = '0';
        } catch (e) {}
      })();
    </script>
  @endif
</body>

</html>
