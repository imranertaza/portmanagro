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

  $footerMenuModel = \App\Models\Menu::where('id', 5)
    ->where('enabled', 1)
    ->with([
      'menus' => function ($q) {
        $q->where('enabled', 1)
          ->with(['page', 'category', 'enabledChildren'])
          ->orderBy('order')
          ->orderBy('id');
      },
    ])
    ->first();

  $footerRootItems = $footerMenuModel ? $footerMenuModel->menus : collect();
  $shopMenuGroup = $footerRootItems->first(fn ($item) => strtolower(trim((string) $item->name)) === 'shop');
  $companyMenuGroup = $footerRootItems->first(fn ($item) => in_array(strtolower(trim((string) $item->name)), ['information', 'company'], true));
  $shopMenuItems = $shopMenuGroup ? ($shopMenuGroup->enabledChildren ?? collect()) : collect();
  $companyMenuItems = $companyMenuGroup ? ($companyMenuGroup->enabledChildren ?? collect()) : collect();

  $resolveFooterHref = function ($item) {
    $raw = trim((string) ($item->url ?? '#'));
    if ($raw === '' || $raw === '#') return '#';
    if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
      return $raw;
    }
    return url($raw);
  };
  $isExternalFooterHref = function (string $href): bool {
    if (!str_starts_with($href, 'http://') && !str_starts_with($href, 'https://')) {
      return false;
    }
    $host = parse_url($href, PHP_URL_HOST);
    return !empty($host) && strtolower($host) !== strtolower((string) request()->getHost());
  };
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
        @foreach($shopMenuItems as $menuItem)
          @php
            $href = $resolveFooterHref($menuItem);
            $external = $isExternalFooterHref($href);
          @endphp
          <a href="{{ $href }}"@if($external) target="_blank" rel="noopener noreferrer"@endif>{{ $menuItem->name }}</a>
          @foreach(($menuItem->enabledChildren ?? collect()) as $child)
            @php
              $childHref = $resolveFooterHref($child);
              $childExternal = $isExternalFooterHref($childHref);
            @endphp
            <a href="{{ $childHref }}"@if($childExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $child->name }}</a>
          @endforeach
        @endforeach
      </div>
      <div>
        <h4>Information</h4>
        @foreach($companyMenuItems as $menuItem)
          @php
            $href = $resolveFooterHref($menuItem);
            $external = $isExternalFooterHref($href);
          @endphp
          <a href="{{ $href }}"@if($external) target="_blank" rel="noopener noreferrer"@endif>{{ $menuItem->name }}</a>
          @foreach(($menuItem->enabledChildren ?? collect()) as $child)
            @php
              $childHref = $resolveFooterHref($child);
              $childExternal = $isExternalFooterHref($childHref);
            @endphp
            <a href="{{ $childHref }}"@if($childExternal) target="_blank" rel="noopener noreferrer"@endif>{{ $child->name }}</a>
          @endforeach
        @endforeach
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
      <span>&copy; {{ date('Y') }} {{ $footerBrandName }}. All rights reserved. Developed By <a href="https://dnationsoft.com" target="_blank">DNationSoft</a></span>
      <span>Cash on delivery</span>
    </div>
  </div>
</footer>
