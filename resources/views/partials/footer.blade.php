@php
  $footerSettings = \App\Models\Setting::allCached();
  $footerAddress = trim((string) (array_key_exists('address', $footerSettings) ? $footerSettings['address'] : ($settings['address'] ?? '')));
  $footerPhone = trim((string) (array_key_exists('phone', $footerSettings) ? $footerSettings['phone'] : ($settings['phone'] ?? '')));
  $footerPhoneHref = preg_replace('/[^0-9+]/', '', $footerPhone);
  $footerEmail = trim((string) (array_key_exists('email', $footerSettings) ? $footerSettings['email'] : ($settings['email'] ?? '')));
  $footerBrandName = trim((string) (array_key_exists('brand_name', $footerSettings) ? $footerSettings['brand_name'] : ($settings['brand_name'] ?? 'Portman Agro'))) ?: 'Portman Agro';
  $footerDescription = trim((string) (array_key_exists('footer_description', $footerSettings) ? $footerSettings['footer_description'] : ($settings['footer_description'] ?? '')));
  $footerLogo = trim((string) (array_key_exists('footer_logo', $footerSettings) ? $footerSettings['footer_logo'] : ($settings['footer_logo'] ?? '')));
  $storeLogo = trim((string) (array_key_exists('store_logo', $footerSettings) ? $footerSettings['store_logo'] : ($settings['store_logo'] ?? '')));
  if ($footerLogo !== '' && !str_contains($footerLogo, 'placehold.co')) {
    $footerLogoUrl = getImageUrl($footerLogo);
  } elseif ($storeLogo !== '' && !str_contains($storeLogo, 'placehold.co')) {
    $footerLogoUrl = getImageUrl($storeLogo);
  } else {
    $footerLogoUrl = asset('themes/default/assets/portmanagro/image/No-Background-logo.png');
  }
@endphp
<footer>
  <div class="wrap">
    <div class="fgrid">
      <div>
        <img src="{{ $footerLogoUrl }}" alt="{{ $footerBrandName }}">
        <p>{{ $footerDescription !== '' ? $footerDescription : 'Natural honey, nuts and healthy foods from trusted farms to your home.' }}</p>
      </div>
      <div>
        <h4>Shop</h4>
        <a href="{{ url('/products?cat=Honey') }}">Honey</a>
        <a href="{{ url('/products?cat=' . urlencode('Nuts & seeds')) }}">Nuts &amp; seeds</a>
        <a href="{{ url('/products?cat=' . urlencode('Healthy foods')) }}">Healthy foods</a>
        <a href="{{ url('/products?cat=' . urlencode('Natural foods')) }}">Natural foods</a>
      </div>
      <div>
        <h4>Information</h4>
        <a href="{{ url('/about') }}">About us</a>
        <a href="{{ url('/contact') }}">Contact us</a>
        <a href="{{ url('/cart') }}">Your cart</a>
        <a href="{{ url('/checkout') }}">Checkout</a>
      </div>
      <div>
        <h4>Contact</h4>
        @if($footerAddress !== '')
          <a href="{{ url('/contact') }}">{{ $footerAddress }}</a>
        @endif
        @if($footerPhone !== '')
          @if($footerPhoneHref !== '')
            <a href="tel:{{ $footerPhoneHref }}">{{ $footerPhone }}</a>
          @else
            <a href="{{ url('/contact') }}">{{ $footerPhone }}</a>
          @endif
        @endif
        @if($footerEmail !== '')
          <a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>
        @endif
      </div>
    </div>
    <div class="copy">
      <span>&copy; {{ date('Y') }} {{ $footerBrandName }}. All rights reserved.</span>
      <span>Cash on delivery &middot; bKash &middot; Nagad</span>
    </div>
  </div>
</footer>
