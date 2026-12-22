<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @include('themes.default.partials.seo_meta', ['seoPagePrefix' => 'Checkout'])
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('themes/default/assets/css/portman-template.css') }}">
  <link rel="icon" href="{{ getImageUrl($settings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/x-icon">
  <script src="{{ asset('themes/default/assets/portmanagro/js/header.js') }}" defer></script>
</head>

<body data-pg="checkout">
  @php
    $cart = $cart ?? session()->get('cart', []);
    $customer = $customer ?? (auth()->guard('customer')->check() ? \App\Models\Customer::find(auth()->guard('customer')->id()) : null);
    $countries = $countries ?? \App\Models\Country::active()->orderBy('name')->get();
    $shippingMethods = $shippingMethods ?? \App\Models\ShippingMethod::where('status', 1)->get();
    $paymentMethods = $paymentMethods ?? \App\Models\PaymentMethod::active()->orderBy('id')->get();

    $subtotal = $subtotal ?? collect($cart)->sum(function ($item) {
      return ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
    });

    $isCartFreeDelivery = $isCartFreeDelivery ?? false;
    $defaultShippingCost = $defaultShippingCost ?? (count($shippingMethods) > 0 ? (float) ($shippingMethods[0]->cost ?? 0.00) : 0.00);
    $shippingCharge = $shippingCharge ?? (empty($cart) || $isCartFreeDelivery ? 0.00 : $defaultShippingCost);
    $discount = $discount ?? 0.00;
    $appliedCoupon = session()->get('applied_coupon');
    if ($appliedCoupon && $discount == 0) {
      if ($appliedCoupon->discount_on == 1) {
        $discount = $appliedCoupon->discount_type == 1 ? $subtotal * ($appliedCoupon->discount / 100) : (float) $appliedCoupon->discount;
      } else {
        $discount = $appliedCoupon->discount_type == 1 ? $shippingCharge * ($appliedCoupon->discount / 100) : (float) $appliedCoupon->discount;
        $discount = min($discount, $shippingCharge);
      }
      $discount = min($discount, $subtotal + $shippingCharge);
    }
    $finalAmount = $finalAmount ?? max(0, $subtotal + $shippingCharge - $discount);
    $defaultCountryId = optional($countries->firstWhere('iso_code_2', 'BD'))->id
      ?? optional($countries->first())->id
      ?? '';
    $selectedCountryId = old('payment_country_id', $defaultCountryId);

    // Dynamic product catalog mapping for cart retrieval
    $dbProducts = \App\Models\Product::with(['categories', 'special', 'productOptions.option', 'productOptions.optionValue'])->where('status', 1)->get();
    $dbProductsJs = $dbProducts->map(function ($p, $idx) {
      $firstCat = $p->categories->first();
      $catName = $firstCat ? $firstCat->category_name : 'General';
      $specialPrice = $p->special_price;
      $hasDiscount = $specialPrice !== null && $specialPrice < $p->price;
      $displayPrice = $hasDiscount ? (float) $specialPrice : (float) $p->price;
      $oldPrice = $hasDiscount ? (float) $p->price : null;
      $palettes = ['#FBE7C4', '#FDF1D6', '#EADFCB', '#F1E6D2', '#D8EDD8', '#E3F2E1', '#D5EFFA', '#FFF4D6'];
      $bg = $palettes[$idx % count($palettes)];
      $defaultIcons = ['jar', 'bag', 'pack', 'bottle'];
      $iconRef = $defaultIcons[$idx % 4];
      if ($firstCat && !empty($firstCat->icon_class) && !str_contains($firstCat->icon_class, ' ')) {
        $iconRef = ltrim($firstCat->icon_class, '#');
      }
      return [
        'id' => $p->id,
        'n' => $p->name,
        'c' => $catName,
        'p' => $displayPrice,
        'o' => $oldPrice,
        's' => $iconRef,
        'bg' => $bg,
      ];
    })->values()->toArray();

    $templateProducts = [
      ['id' => 1, 'n' => 'Raw Forest Honey 500g', 'c' => 'Honey', 'p' => 850, 'o' => 1050, 's' => 'jar', 'bg' => '#FBE7C4'],
      ['id' => 2, 'n' => 'Mustard Flower Honey 500g', 'c' => 'Honey', 'p' => 650, 'o' => null, 's' => 'jar', 'bg' => '#FDF1D6'],
      ['id' => 3, 'n' => 'Roasted Almonds 250g', 'c' => 'Nuts & seeds', 'p' => 720, 'o' => null, 's' => 'bag', 'bg' => '#EADFCB'],
      ['id' => 4, 'n' => 'Cashew Nuts 250g', 'c' => 'Nuts & seeds', 'p' => 780, 'o' => null, 's' => 'bag', 'bg' => '#F1E6D2'],
      ['id' => 5, 'n' => 'Premium Medjool Dates 500g', 'c' => 'Healthy foods', 'p' => 950, 'o' => null, 's' => 'pack', 'bg' => '#D8EDD8'],
      ['id' => 6, 'n' => 'Rolled Oats 1kg', 'c' => 'Healthy foods', 'p' => 420, 'o' => null, 's' => 'pack', 'bg' => '#E3F2E1'],
      ['id' => 7, 'n' => 'Cold-Pressed Mustard Oil 1L', 'c' => 'Natural foods', 'p' => 580, 'o' => null, 's' => 'bottle', 'bg' => '#D5EFFA'],
      ['id' => 8, 'n' => 'Pure Cow Ghee 500g', 'c' => 'Natural foods', 'p' => 1150, 'o' => 1350, 's' => 'jar', 'bg' => '#FFF4D6'],
    ];

    $productsMap = [];
    foreach ($templateProducts as $tp) {
      $productsMap[$tp['id']] = $tp;
    }
    foreach ($dbProductsJs as $dp) {
      $productsMap[$dp['id']] = $dp;
    }
    $allProducts = array_values($productsMap);

    $productDefaultOptions = [];
    foreach ($dbProducts as $p) {
      if ($p->productOptions && $p->productOptions->count() > 0) {
        $firstPo = $p->productOptions->first();
        $productDefaultOptions[$p->id] = [
          $firstPo->option_value_id => [
            'name' => $firstPo->option->name ?? 'Option',
            'value' => $firstPo->optionValue->name ?? '',
          ]
        ];
      }
    }
  @endphp

  <div id="hdr">
    @include('themes.default.partials.header')
  </div>

  <div class="pagehead">
    <div class="wrap">
      <h1 id="title">Checkout</h1>
      <p class="crumb"><a href="{{ url('/') }}">Home</a> / <a href="{{ url('/cart') }}">Cart</a> / Checkout</p>
    </div>
  </div>

  <main class="page">
    <div class="wrap">
      <!-- Empty Cart State -->
      <div class="ok" id="empty-cart-box" style="display: none;">
        <h2>Nothing to check out yet</h2>
        <p>Your cart is empty.</p>
        <a class="btn primary" href="{{ url('/products') }}">Browse products</a>
      </div>

      <!-- Checkout Container -->
      <div class="two" id="chk">
        <form class="f" id="co" method="POST" action="{{ route('checkout.post') }}">
          @csrf
          @if(!$customer)
            @php
              $createAccountChecked = (bool) old('new_acc_create');
            @endphp
            <div class="checkout-login-banner full" role="region" aria-label="Returning customer sign in">
              <div class="checkout-login-copy">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                  <circle cx="12" cy="7" r="4" />
                </svg>
                <span>Already have an account? Sign in for faster checkout and order tracking.</span>
              </div>
              <a href="{{ route('checkout.login') }}" class="checkout-login-link">Login</a>
            </div>

            <div class="checkout-account-card full">
              <label class="checkout-account-toggle" for="new_acc_create">
                <input type="checkbox" id="new_acc_create" name="new_acc_create" value="1"
                  {{ $createAccountChecked ? 'checked' : '' }}
                  aria-controls="create_account_fields"
                  aria-expanded="{{ $createAccountChecked ? 'true' : 'false' }}">
                <span>Create an account with this order?</span>
              </label>
            </div>
          @endif

          <h3>Delivery details</h3>

          @if(isset($errors) && $errors->any())
            <div
              style="grid-column: 1 / -1; background: #fff3f3; border: 1px solid #f5c2c7; color: #842029; padding: 14px 18px; border-radius: 12px; margin-bottom: 8px;">
              <strong style="display: block; margin-bottom: 6px;">Please correct the errors below:</strong>
              <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <label>Full name
            <input required name="full_name"
              value="{{ old('full_name', $customer ? trim($customer->firstname . ' ' . $customer->lastname) : '') }}"
              placeholder="Your name">
          </label>

          <label>Mobile number
            <input required type="tel" name="phone" value="{{ old('phone', $customer ? $customer->phone : '') }}"
              placeholder="01XXX-XXXXXX">
          </label>

          <label>Email
            <input required type="email" name="email" value="{{ old('email', $customer ? $customer->email : '') }}"
              placeholder="you@example.com">
            @error('email')
              <span class="checkout-field-error">
                {{ $message }}
                @if(!$customer && str_contains(strtolower($message), 'already exists'))
                  <a href="{{ route('checkout.login') }}">Log in instead</a>
                @endif
              </span>
            @enderror
          </label>

          <label>District
            <select name="payment_city" id="payment_city" required>
              @php
                $selectedCity = old('payment_city', $customer ? ($customer->city ?: 'Khulna') : 'Khulna');
              @endphp
              <option value="Khulna" {{ $selectedCity == 'Khulna' ? 'selected' : '' }}>Khulna</option>
              <option value="Dhaka" {{ $selectedCity == 'Dhaka' ? 'selected' : '' }}>Dhaka</option>
              <option value="Chattogram" {{ $selectedCity == 'Chattogram' ? 'selected' : '' }}>Chattogram</option>
              <option value="Jessore" {{ $selectedCity == 'Jessore' ? 'selected' : '' }}>Jessore</option>
              <option value="Rajshahi" {{ $selectedCity == 'Rajshahi' ? 'selected' : '' }}>Rajshahi</option>
              <option value="Sylhet" {{ $selectedCity == 'Sylhet' ? 'selected' : '' }}>Sylhet</option>
              <option value="Other" {{ $selectedCity == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
          </label>

          <label>Postal Code
            <input type="text" name="zip" id="zip"
              value="{{ old('zip', $customer ? ($customer->postcode ?? '') : '') }}"
              placeholder="e.g. 1205 or SW1A 1AA" maxlength="10" autocomplete="postal-code" required>
          </label>

          <label>Country
            <select name="payment_country_id" id="payment_country_id" required>
              <option value="">Select country</option>
              @foreach($countries as $country)
                <option value="{{ $country->id }}" {{ (string) $selectedCountryId === (string) $country->id ? 'selected' : '' }}>
                  {{ $country->name }}
                </option>
              @endforeach
            </select>
          </label>

          @if(!$customer)
            <div class="checkout-account-fields full" id="create_account_fields" style="display: {{ $createAccountChecked ? 'grid' : 'none' }};">
              <div class="checkout-field">
                <label for="checkout_password">Password</label>
                <div class="auth-input-wrap checkout-password-wrap">
                  <input type="password" id="checkout_password" name="password"
                    class="auth-input-has-trail @error('password') is-invalid @enderror"
                    placeholder="At least 6 characters" autocomplete="new-password" minlength="6"
                    {{ $createAccountChecked ? 'required' : 'disabled' }}>
                  <button type="button" class="auth-input-trail" data-toggle-password="checkout_password"
                    aria-label="Show password" aria-pressed="false">
                    <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                      <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                      <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                      <line x1="1" y1="1" x2="23" y2="23" />
                    </svg>
                    <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                      <circle cx="12" cy="12" r="3" />
                    </svg>
                  </button>
                </div>
                @error('password')
                  <span class="checkout-field-error">{{ $message }}</span>
                @enderror
              </div>

              <div class="checkout-field">
                <label for="checkout_password_confirmation">Confirm Password</label>
                <div class="auth-input-wrap checkout-password-wrap">
                  <input type="password" id="checkout_password_confirmation" name="password_confirmation"
                    class="auth-input-has-trail"
                    placeholder="Re-enter your password" autocomplete="new-password" minlength="6"
                    {{ $createAccountChecked ? 'required' : 'disabled' }}>
                  <button type="button" class="auth-input-trail" data-toggle-password="checkout_password_confirmation"
                    aria-label="Show password" aria-pressed="false">
                    <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                      <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                      <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                      <line x1="1" y1="1" x2="23" y2="23" />
                    </svg>
                    <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                      <circle cx="12" cy="12" r="3" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          @endif

          <label class="full">Full address
            <input required name="address_1"
              value="{{ old('address_1', $customer ? ($customer->address_1 ?? $customer->address) : '') }}"
              placeholder="House, road, area">
          </label>

          <label class="full">Order notes (optional)
            <textarea rows="3" name="comment" placeholder="Anything we should know?">{{ old('comment') }}</textarea>
          </label>

          <!-- Hidden default fields required by CheckoutController -->
          <input type="hidden" name="address_2" value="{{ old('address_2', '') }}">
          <h3>Shipping method</h3>
          <div class="pay full" id="shipping_methods_container" style="margin-bottom: 20px;">
            @php
              $selectedShippingMethod = old('shippingMethod', (count($shippingMethods) > 0 ? $shippingMethods->first()->code : 'zone'));
              $zoneMethod = $shippingMethods->firstWhere('code', 'zone');
              $selectedZoneId = old('shipping_zone_id', ($zoneMethod->selected_zone_id ?? ($zoneMethod->zones[0]->id ?? null)));
            @endphp
            @forelse($shippingMethods as $method)
              <div class="shipping-method-item" data-method="{{ $method->code }}" style="display: flex; flex-direction: column; gap: 6px;">
                <label style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; margin: 0; width: 100%; box-sizing: border-box;">
                  <div style="display: flex; align-items: center; gap: 12px;">
                    <input type="radio" name="shippingMethod" value="{{ $method->code }}"
                      {{ $selectedShippingMethod == $method->code ? 'checked' : '' }}
                      data-code="{{ $method->code }}"
                      data-cost="{{ $method->cost ?? 0 }}" required>
                    <div>
                      <div style="font-weight: 600; color: #1f2937;">{{ $method->name }}</div>
                      @if(!empty($method->description))
                        <div style="font-size: 13px; color: var(--muted); margin-top: 2px;">{{ $method->description }}</div>
                      @endif
                    </div>
                  </div>
                  <div style="font-weight: 700; white-space: nowrap; margin-left: 12px; color: #1f2937;" class="method-cost-display" id="cost_display_{{ $method->code }}">
                    {{ ($isCartFreeDelivery || ($method->cost ?? 0) == 0) ? 'Free' : format_taka($method->cost) }}
                  </div>
                </label>

                @if($method->code === 'zone' && !empty($method->zones) && count($method->zones) > 0)
                  <div id="zone_options_container" style="display: {{ $selectedShippingMethod == 'zone' ? 'flex' : 'none' }}; flex-direction: column; gap: 6px; padding: 4px 0 4px 28px;">
                    <div style="font-size: 13px; font-weight: 600; color: #4b5563; margin-top: 2px;">Delivery Zone:</div>
                    @foreach($method->zones as $z)
                      <label class="zone-sublabel" data-zone-id="{{ $z->id }}" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; border: 1.5px solid var(--line); border-radius: 8px; cursor: pointer; font-size: 13.5px; margin: 0; box-sizing: border-box;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                          <input type="radio" name="shipping_zone_id" value="{{ $z->id }}"
                            {{ $selectedZoneId == $z->id ? 'checked' : '' }}
                            data-rate="{{ (float)$z->value }}"
                            data-title="{{ $z->title }}"
                            data-label="{{ $z->label }}">
                          <span style="font-weight: 500; color: #1f2937;">{{ $z->title }}</span>
                        </div>
                        <span style="font-weight: 700; color: var(--green, #22543d);" id="zone_rate_display_{{ $z->id }}">
                          {{ $isCartFreeDelivery ? 'Free' : format_taka((float)$z->value) }}
                        </span>
                      </label>
                    @endforeach
                  </div>
                @endif
              </div>
            @empty
              <p style="color: #e02424; font-size: 14px;">No shipping methods available.</p>
            @endforelse
          </div>

          <h3>Payment method</h3>
          <div class="pay full" id="payment_methods_container" style="margin-bottom: 20px;">
            @php
              $selectedPayment = old('payment_method', ($paymentMethods->first()->name ?? ''));
            @endphp
            @forelse($paymentMethods as $pm)
              @php
                $pmImg = null;
                if (!empty($pm->image)) {
                  if (str_starts_with($pm->image, 'http://') || str_starts_with($pm->image, 'https://')) {
                    $pmImg = $pm->image;
                  } elseif (file_exists(public_path('storage/' . $pm->image))) {
                    $pmImg = asset('storage/' . $pm->image);
                  } elseif (file_exists(public_path($pm->image))) {
                    $pmImg = asset($pm->image);
                  } elseif (file_exists(public_path('uploads/' . $pm->image))) {
                    $pmImg = asset('uploads/' . $pm->image);
                  } else {
                    $pmImg = asset('storage/' . $pm->image);
                  }
                }
                $instruction = is_array($pm->settings) ? ($pm->settings['instruction'] ?? $pm->settings['instructions'] ?? null) : null;
                $isChosen = ($selectedPayment === $pm->name || $selectedPayment === $pm->code || (!old('payment_method') && $loop->first));
              @endphp
              <div class="payment-method-item" data-code="{{ $pm->code }}" style="display: flex; flex-direction: column; gap: 4px;">
                <label style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; margin: 0; width: 100%; box-sizing: border-box;">
                  <div style="display: flex; align-items: center; gap: 12px;">
                    <input type="radio" name="payment_method" value="{{ $pm->name }}"
                      data-code="{{ $pm->code }}"
                      {{ $isChosen ? 'checked' : '' }} required>
                    <span style="font-weight: 600; color: #1f2937;">{{ $pm->name }}</span>
                  </div>
                  <!-- @if($pmImg) -->
                    <!-- <img src="{{ $pmImg }}" alt="{{ $pm->name }}" style="max-height: 28px; max-width: 90px; object-fit: contain;" onerror="this.style.display='none';"> -->
                  <!-- @endif -->
                </label>
                @if(!empty($instruction))
                  <div class="payment-instruction" id="payment_instruction_{{ $pm->code }}" style="font-size: 13px; color: #4b5563; margin: 2px 0 6px 34px; padding: 10px 14px; background: #f8fafc; border-left: 3px solid var(--green, #22543d); border-radius: 4px; display: {{ $isChosen ? 'block' : 'none' }}; line-height: 1.5;">
                    {!! nl2br(e($instruction)) !!}
                  </div>
                @endif
              </div>
            @empty
              <p style="color: #e02424; font-size: 14px;">No payment methods available.</p>
            @endforelse
          </div>

          <button type="submit" class="btn primary full" id="btn_submit_order" style="margin-top:8px">Place
            order</button>
        </form>

        <div class="box2" id="osum">
          <h3>Your order</h3>
          <div id="order-items-list">
            @if(!empty($cart))
              @foreach($cart as $item)
                <div class="r">
                  <span>{{ $item['name'] ?? ($item['title'] ?? 'Product') }} × {{ $item['quantity'] }}</span>
                  <span>{{ format_taka(from_paisa(to_paisa($item['price'] ?? 0) * ((int) ($item['quantity'] ?? 1)))) }}</span>
                </div>
              @endforeach
            @endif
          </div>

          <!-- Coupon Apply Section -->
          <!-- <div style="margin: 14px 0 8px; padding-top: 10px; border-top: 1px solid var(--line);">
            <div style="display: flex; gap: 8px;">
              <input type="text" id="coupon_code" placeholder="Coupon code"
                value="{{ $appliedCoupon ? $appliedCoupon->code : '' }}"
                style="flex: 1; padding: 8px 14px; border: 2px solid var(--line); border-radius: 999px; font: inherit; font-size: 14px; min-width: 0;">
              <button type="button" id="btn_apply_coupon" class="btn primary"
                style="padding: 8px 18px; font-size: 13px; border-radius: 999px; white-space: nowrap;">Apply</button>
            </div>
            <div id="coupon_msg" style="font-size: 13px; margin-top: 6px; display: none;"></div>
          </div> -->

          <div class="r" style="margin-top: 10px;">
            <span>Subtotal</span>
            <span id="val_subtotal">{{ format_taka($subtotal) }}</span>
          </div>

          <div class="r" id="row_discount" style="{{ $discount > 0 ? '' : 'display: none;' }}">
            <span>Discount <button type="button" id="btn_remove_coupon"
                style="color: #e02424; font-size: 12px; margin-left: 6px; text-decoration: underline; background: none; border: 0; cursor: pointer; padding: 0;">[Remove]</button></span>
            <span id="val_discount" style="color: var(--green);">-{{ format_taka($discount) }}</span>
          </div>

          <div class="r">
            <span>Delivery</span>
            <span id="val_shipping">{{ $shippingCharge > 0 ? format_taka($shippingCharge) : 'Free' }}</span>
          </div>

          <div class="r t">
            <span>Total</span>
            <span id="val_total">{{ format_taka($finalAmount) }}</span>
          </div>
        </div>
      </div>
    </div>
  </main>

  <div id="ftr">
    @include('themes.default.partials.footer')
  </div>

  <script>
    (function () {
      try {
        const pcart = JSON.parse(localStorage.getItem('pcart') || '{}');
        const count = Object.values(pcart).reduce((a, b) => a + b, 0);
        const serverCount = {{ count($cart) }};
        const eb = document.getElementById('empty-cart-box');
        const chk = document.getElementById('chk');
        if (count === 0 && serverCount === 0) {
          if (eb) eb.style.display = 'block';
          if (chk) chk.style.display = 'none';
        } else {
          if (eb) eb.style.display = 'none';
          if (chk) chk.style.display = 'grid';
        }
      } catch (e) { }
    })();
  </script>

  <script>
    const P = @json($allProducts);
    const defaultOptions = @json($productDefaultOptions);
    const get = id => P.find(p => p.id == id) || { id: id, n: 'Product #' + id, p: 0, s: 'jar', bg: '#FBE7C4' };
    const toPaisa = n => Math.round((Number(n) || 0) * 100);
    const fromPaisa = p => p / 100;
    const tk = n => '৳' + fromPaisa(toPaisa(n)).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const csrfToken = '{{ csrf_token() }}';

    let cart = {};
    try { cart = JSON.parse(localStorage.getItem('pcart') || '{}'); } catch (e) { }
    let cartOpts = {};
    try { cartOpts = JSON.parse(localStorage.getItem('pcart_options') || '{}'); } catch (e) { }

    const unitPricePaisa = id => {
      const item = get(id);
      const diff = (cartOpts[id] && cartOpts[id].priceDiff) ? Number(cartOpts[id].priceDiff) : 0;
      return Math.max(0, toPaisa(item?.p || 0) + toPaisa(diff));
    };
    const unitPrice = id => fromPaisa(unitPricePaisa(id));

    const cnt = () => Object.values(cart).reduce((a, b) => a + b, 0);
    const subPaisa = () => Object.keys(cart).reduce((s, i) => s + (Number(cart[i]) || 0) * unitPricePaisa(i), 0);
    const sub = () => fromPaisa(subPaisa());
    let currentShippingRate = {{ (float) $shippingCharge }};
    const ship = () => !sub() ? 0 : currentShippingRate;

    let serverDiscount = {{ (float) $discount }};

    function renderCartSummary() {
      const keys = Object.keys(cart);
      const totalCount = cnt();
      const serverCartCount = {{ count($cart) }};

      const emptyBox = document.getElementById('empty-cart-box');
      const chkBox = document.getElementById('chk');
      const countEl = document.getElementById('count');

      if (countEl) {
        countEl.textContent = totalCount;
      }

      if (totalCount === 0 && serverCartCount === 0) {
        if (emptyBox) emptyBox.style.display = 'block';
        if (chkBox) chkBox.style.display = 'none';
        return;
      }

      if (emptyBox) emptyBox.style.display = 'none';
      if (chkBox) chkBox.style.display = 'grid';

      // If localStorage cart has items, render them matching Cart page
      if (keys.length > 0) {
        const itemsListEl = document.getElementById('order-items-list');
        if (itemsListEl) {
          itemsListEl.innerHTML = keys.map(i => {
            const item = get(i);
            const qty = cart[i];
            const price = unitPrice(i);
            const optText = (cartOpts[i] && Array.isArray(cartOpts[i].labels) && cartOpts[i].labels.length) ? ` (${cartOpts[i].labels.join(', ')})` : '';
            return `<div class="r">
              <span>${item?.n || ('Product #' + i)}${optText} × ${qty}</span>
              <span>${tk(fromPaisa(unitPricePaisa(i) * (Number(qty) || 0)))}</span>
            </div>`;
          }).join('');
        }

        const subtotalPaisa = subPaisa();
        const subtotal = fromPaisa(subtotalPaisa);
        const shippingCharge = ship();
        const grandTotal = fromPaisa(Math.max(0, subtotalPaisa + toPaisa(shippingCharge) - toPaisa(serverDiscount)));

        const subEl = document.getElementById('val_subtotal');
        if (subEl) subEl.textContent = tk(subtotal);

        const shipEl = document.getElementById('val_shipping');
        if (shipEl) shipEl.textContent = shippingCharge > 0 ? tk(shippingCharge) : 'Free';

        const totEl = document.getElementById('val_total');
        if (totEl) totEl.textContent = tk(grandTotal);
      }
    }

    // Atomic cart sync to session so server postCheckout and shipping calculations use one source
    let isCartSyncing = false;
    let isShippingUpdating = false;
    let isOrderSubmitting = false;
    let syncPromise = null;

    function updateSubmitButtonState() {
      const btn = document.getElementById('btn_submit_order');
      if (!btn || isOrderSubmitting) return;
      btn.disabled = isCartSyncing || isShippingUpdating;
    }

    function renderAuthoritativeOrderItems(items) {
      const itemsListEl = document.getElementById('order-items-list');
      if (!itemsListEl || !Array.isArray(items)) return;
      itemsListEl.innerHTML = items.map(item => {
        const optVals = item.options ? Object.values(item.options) : [];
        const optLabels = optVals.map(o => `${o.name}: ${o.value}${Number(o.price) > 0 ? ` (${o.price_prefix || '+'}${tk(o.price)})` : ''}`);
        const optText = optLabels.length ? ` (${optLabels.join(', ')})` : '';
        const lineTotal = fromPaisa(toPaisa(item.price) * (Number(item.quantity) || 1));
        return `<div class="r">
          <span>${item.name || ('Product #' + item.id)}${optText} × ${item.quantity}</span>
          <span>${tk(lineTotal)}</span>
        </div>`;
      }).join('');
    }

    function syncCartToSession() {
      if (syncPromise) return syncPromise;
      const keys = Object.keys(cart);
      const items = keys.map(pid => {
        const entry = {
          product_id: pid,
          quantity: cart[pid]
        };
        if (cartOpts && cartOpts[pid] && cartOpts[pid].options) {
          entry.options = cartOpts[pid].options;
        } else if (defaultOptions && defaultOptions[pid]) {
          entry.options = defaultOptions[pid];
        }
        return entry;
      });

      isCartSyncing = true;
      updateSubmitButtonState();

      syncPromise = (async () => {
        try {
          const res = await fetch('{{ route("cart.sync") }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ items })
          });
          const data = await res.json();
          if (data && data.success) {
            if (Array.isArray(data.items) && data.items.length > 0) {
              renderAuthoritativeOrderItems(data.items);
            }
            const countEl = document.getElementById('count');
            if (countEl && Number.isFinite(Number(data.cart_count))) {
              countEl.textContent = Number(data.cart_count);
            }
            sessionStorage.setItem('checkout_synced_hash', JSON.stringify({ cart, cartOpts }));
          }
        } catch (err) {
          console.error('syncCartToSession error:', err);
        } finally {
          isCartSyncing = false;
          syncPromise = null;
          updateSubmitButtonState();
        }
      })();

      return syncPromise;
    }

    // 1. Zone Selection via AJAX (checkout.zones)
    async function loadZones(countryId) {
      if (!countryId) return;
      try {
        const res = await fetch('{{ route("checkout.zones") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({ country_id: countryId })
        });
        const data = await res.json();
        if (data && data.success && Array.isArray(data.zones) && data.zones.length > 0) {
          const citySelect = document.getElementById('payment_city');
          if (citySelect) {
            const currentVal = citySelect.value;
            let matchedCity = false;
            citySelect.innerHTML = '';
            data.zones.forEach(z => {
              const opt = document.createElement('option');
              opt.value = z.name;
              opt.textContent = z.name;
              if (z.name === currentVal || String(z.id) === String(currentVal)) {
                opt.selected = true;
                matchedCity = true;
              }
              citySelect.appendChild(opt);
            });
            if (!matchedCity && citySelect.value) {
              citySelect.dispatchEvent(new Event('change'));
            }
          }
        }
      } catch (e) {
        console.error('loadZones error:', e);
      }
    }

    // 2. Shipping Rate Selection via AJAX (checkout.shipping-rate)
    let shippingAbortController = null;
    let shippingRequestSeq = 0;

    async function updateShippingRate() {
      if (syncPromise) {
        await syncPromise;
      }

      if (shippingAbortController) {
        shippingAbortController.abort();
      }
      shippingAbortController = new AbortController();
      const reqSeq = ++shippingRequestSeq;

      const cityEl = document.getElementById('payment_city');
      const countryEl = document.getElementById('payment_country_id');
      const selectedRadio = document.querySelector('input[name="shippingMethod"]:checked');
      const selectedZoneRadio = document.querySelector('input[name="shipping_zone_id"]:checked');
      const city = cityEl ? cityEl.value : '';
      const countryId = countryEl ? countryEl.value : '{{ $defaultCountryId }}';
      const shippingMethod = selectedRadio ? selectedRadio.value : 'zone';
      const zoneId = (shippingMethod === 'zone' && selectedZoneRadio) ? selectedZoneRadio.value : null;

      isShippingUpdating = true;
      updateSubmitButtonState();

      try {
        const payload = {
          city_id: city,
          country_id: countryId,
          shipping_method: shippingMethod
        };
        if (zoneId) {
          payload.shipping_zone_id = zoneId;
        }

        const res = await fetch('{{ route("checkout.shipping-rate") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(payload),
          signal: shippingAbortController.signal
        });
        if (!res.ok) {
          throw new Error('Shipping rate request failed with status ' + res.status);
        }
        const data = await res.json();
        if (reqSeq !== shippingRequestSeq) return;

        if (data && data.success) {
          const parsedCharge = Number(data.charge);
          currentShippingRate = Number.isFinite(parsedCharge) ? parsedCharge : 0;
          const shipCharge = currentShippingRate;

          const parsedSubtotal = Number(data.subtotal);
          const localSub = sub();
          const serverHasCart = Number.isFinite(parsedSubtotal) && parsedSubtotal > 0;
          const subtotalVal = serverHasCart ? parsedSubtotal : localSub;

          const parsedDiscount = Number(data.discount);
          serverDiscount = Number.isFinite(parsedDiscount) ? parsedDiscount : 0;

          const parsedGrandTotal = Number(data.grand_total);
          const grandTotal = (serverHasCart && Number.isFinite(parsedGrandTotal))
            ? parsedGrandTotal
            : fromPaisa(Math.max(0, toPaisa(subtotalVal) + toPaisa(shipCharge) - toPaisa(serverDiscount)));

          const shipEl = document.getElementById('val_shipping');
          if (shipEl) {
            shipEl.textContent = shipCharge > 0 ? tk(shipCharge) : 'Free';
          }
          const subEl = document.getElementById('val_subtotal');
          if (subEl) {
            subEl.textContent = tk(subtotalVal);
          }
          const discRow = document.getElementById('row_discount');
          const discEl = document.getElementById('val_discount');
          if (discRow && discEl) {
            if (serverDiscount > 0) {
              discRow.style.display = 'flex';
              discEl.textContent = '-' + tk(serverDiscount);
            } else {
              discRow.style.display = 'none';
            }
          }
          const totEl = document.getElementById('val_total');
          if (totEl) {
            totEl.textContent = tk(grandTotal);
          }

          // Update cost display on the selected method's radio option
          const methodCostEl = document.getElementById('cost_display_' + shippingMethod);
          if (methodCostEl) {
            methodCostEl.textContent = shipCharge > 0 ? tk(shipCharge) : 'Free';
          }
        }
      } catch (e) {
        if (e && e.name === 'AbortError') return;
        console.error('updateShippingRate error:', e);
      } finally {
        if (reqSeq === shippingRequestSeq) {
          isShippingUpdating = false;
          updateSubmitButtonState();
        }
      }
    }

    // 3. Coupon Apply via AJAX (coupon.apply)
    async function applyCoupon() {
      const codeInput = document.getElementById('coupon_code');
      const code = codeInput ? codeInput.value.trim() : '';
      const msgEl = document.getElementById('coupon_msg');
      if (!code) {
        if (msgEl) {
          msgEl.style.display = 'block';
          msgEl.style.color = '#e02424';
          msgEl.textContent = 'Please enter a coupon code.';
        }
        return;
      }

      try {
        const res = await fetch('{{ route("coupon.apply") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({ coupon_code: code })
        });
        const data = await res.json();
        if (msgEl) {
          msgEl.style.display = 'block';
          msgEl.style.color = data.success ? 'var(--green-d)' : '#e02424';
          msgEl.textContent = data.message;
        }
        if (data.success) {
          await updateShippingRate();
        }
      } catch (e) {
        console.error('applyCoupon error:', e);
      }
    }

    // 4. Coupon Remove via AJAX (coupon.remove)
    async function removeCoupon() {
      const msgEl = document.getElementById('coupon_msg');
      const codeInput = document.getElementById('coupon_code');
      try {
        const res = await fetch('{{ route("coupon.remove") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
          }
        });
        const data = await res.json();
        if (codeInput) codeInput.value = '';
        if (msgEl) {
          msgEl.style.display = 'block';
          msgEl.style.color = 'var(--muted)';
          msgEl.textContent = data.message || 'Coupon removed.';
        }
        await updateShippingRate();
      } catch (e) {
        console.error('removeCoupon error:', e);
      }
    }

    // Event listeners initialization
    document.addEventListener('DOMContentLoaded', function () {
      renderCartSummary();

      // Connect zone loading
      const countryEl = document.getElementById('payment_country_id');
      const countryId = countryEl ? countryEl.value : '{{ $defaultCountryId }}';
      if (countryId) {
        loadZones(countryId);
      }
      if (countryEl) {
        countryEl.addEventListener('change', function () {
          if (this.value) {
            loadZones(this.value);
          }
          updateShippingRate();
        });
      }

      function syncDistrictToZone(cityName) {
        if (!cityName) return;
        const isDhaka = cityName.toLowerCase().includes('dhaka');
        const inDhakaRadio = document.querySelector('input[name="shipping_zone_id"][data-label="in_dhaka"]') ||
                             document.querySelector('input[name="shipping_zone_id"][data-title*="Inside" i]');
        const outDhakaRadio = document.querySelector('input[name="shipping_zone_id"][data-label="out_dhaka"]') ||
                              document.querySelector('input[name="shipping_zone_id"][data-title*="Outside" i]');
        if (isDhaka && inDhakaRadio) {
          inDhakaRadio.checked = true;
        } else if (!isDhaka && outDhakaRadio) {
          outDhakaRadio.checked = true;
        }
      }

      function toggleZoneContainer() {
        const selectedMethod = document.querySelector('input[name="shippingMethod"]:checked');
        const isZone = selectedMethod && selectedMethod.value === 'zone';
        const zoneBox = document.getElementById('zone_options_container');
        if (zoneBox) {
          zoneBox.style.display = isZone ? 'flex' : 'none';
        }
      }

      // Connect shipping method selection
      document.querySelectorAll('input[name="shippingMethod"]').forEach(r => {
        r.addEventListener('change', function () {
          toggleZoneContainer();
          updateShippingRate();
        });
      });

      // Connect zone radio selection (keep district synchronized when conflicting)
      document.querySelectorAll('input[name="shipping_zone_id"]').forEach(r => {
        r.addEventListener('change', function () {
          const citySelect = document.getElementById('payment_city');
          if (citySelect) {
            const label = (this.dataset.label || '').toLowerCase();
            const title = (this.dataset.title || '').toLowerCase();
            const isInDhaka = label === 'in_dhaka' || title.includes('inside');
            const isOutDhaka = label === 'out_dhaka' || title.includes('outside');
            const currentCityIsDhaka = citySelect.value.toLowerCase().includes('dhaka');

            if (isInDhaka && !currentCityIsDhaka) {
              const dhakaOpt = Array.from(citySelect.options).find(o => o.value.toLowerCase().includes('dhaka'));
              if (dhakaOpt) citySelect.value = dhakaOpt.value;
            } else if (isOutDhaka && currentCityIsDhaka) {
              const nonDhakaOpt = Array.from(citySelect.options).find(o => o.value === 'Khulna') ||
                Array.from(citySelect.options).find(o => !o.value.toLowerCase().includes('dhaka'));
              if (nonDhakaOpt) citySelect.value = nonDhakaOpt.value;
            }
          }
          updateShippingRate();
        });
      });

      // Connect payment method instruction toggle
      document.querySelectorAll('input[name="payment_method"]').forEach(r => {
        r.addEventListener('change', function () {
          document.querySelectorAll('.payment-instruction').forEach(el => el.style.display = 'none');
          const parentItem = this.closest('.payment-method-item');
          if (parentItem) {
            const instr = parentItem.querySelector('.payment-instruction');
            if (instr) {
              instr.style.display = 'block';
            }
          }
        });
      });

      // Connect shipping rate on district change
      const cityEl = document.getElementById('payment_city');
      if (cityEl) {
        cityEl.addEventListener('change', function () {
          syncDistrictToZone(this.value);
          updateShippingRate();
        });
      }

      // Connect coupon buttons
      const applyBtn = document.getElementById('btn_apply_coupon');
      if (applyBtn) {
        applyBtn.addEventListener('click', applyCoupon);
      }
      const removeBtn = document.getElementById('btn_remove_coupon');
      if (removeBtn) {
        removeBtn.addEventListener('click', removeCoupon);
      }

      // Sync cart atomically on load (or clear stale session cart), then compute shipping rate once
      const serverCartCountInit = {{ count($cart) }};
      Promise.all([
        loadZones(countryId),
        (Object.keys(cart).length > 0 || serverCartCountInit > 0) ? syncCartToSession() : Promise.resolve()
      ]).then(() => {
        updateShippingRate();
      });

      // Guest account creation toggle & password visibility controls
      const createAccToggle = document.getElementById('new_acc_create');
      const createAccFields = document.getElementById('create_account_fields');
      const checkoutPass = document.getElementById('checkout_password');
      const checkoutPassConfirm = document.getElementById('checkout_password_confirmation');

      function syncCreateAccountFields() {
        if (!createAccToggle || !createAccFields) return;
        const checked = createAccToggle.checked;
        createAccFields.style.display = checked ? 'grid' : 'none';
        createAccToggle.setAttribute('aria-expanded', checked ? 'true' : 'false');
        [checkoutPass, checkoutPassConfirm].forEach(input => {
          if (!input) return;
          input.disabled = !checked;
          input.required = checked;
        });
      }

      if (createAccToggle) {
        syncCreateAccountFields();
        createAccToggle.addEventListener('change', syncCreateAccountFields);
      }

      document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-toggle-password]');
        if (!btn) return;
        const input = document.getElementById(btn.getAttribute('data-toggle-password'));
        if (!input) return;
        const showPassword = input.getAttribute('type') === 'password';
        input.setAttribute('type', showPassword ? 'text' : 'password');
        btn.classList.toggle('is-visible', showPassword);
        btn.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        btn.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
      });

      // Form submit handler: ensure sync before submit, keep localStorage cart until order confirmation
      const formEl = document.getElementById('co');
      if (formEl) {
        formEl.addEventListener('submit', async function (e) {
          if (isOrderSubmitting) {
            e.preventDefault();
            return;
          }
          const keys = Object.keys(cart);
          const currentCartHash = JSON.stringify({ cart, cartOpts });
          const btn = document.getElementById('btn_submit_order');
          if (keys.length > 0 && (isCartSyncing || isShippingUpdating || sessionStorage.getItem('checkout_synced_hash') !== currentCartHash)) {
            e.preventDefault();
            isOrderSubmitting = true;
            if (btn) {
              btn.disabled = true;
              btn.textContent = 'Processing order...';
            }
            await syncCartToSession();
            formEl.submit();
            return;
          }
          isOrderSubmitting = true;
          if (btn) {
            btn.disabled = true;
            btn.textContent = 'Processing order...';
          }
        });
      }

      window.addEventListener('pageshow', function () {
        isOrderSubmitting = false;
        const btn = document.getElementById('btn_submit_order');
        if (btn) {
          btn.disabled = isCartSyncing || isShippingUpdating;
          btn.textContent = 'Place order';
        }
      });
    });
  </script>
</body>

</html>