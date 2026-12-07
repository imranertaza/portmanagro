@php
  $footerSettings = $settings ?? [];
  $footerAddress = trim((string) (array_key_exists('address', $footerSettings) ? $footerSettings['address'] : ($settings['address'] ?? '')));
  $footerPhones = collect(['phone', 'phone_2', 'phone_3'])
    ->map(function ($key) use ($footerSettings, $settings) {
      $number = trim((string) (array_key_exists($key, $footerSettings) ? $footerSettings[$key] : ($settings[$key] ?? '')));
      return [
        'number' => $number,
        'href' => preg_replace('/[^0-9+]/', '', $number),
      ];
    })
    ->filter(fn ($item) => $item['number'] !== '')
    ->values();
  $footerEmail = trim((string) (array_key_exists('email', $footerSettings) ? $footerSettings['email'] : ($settings['email'] ?? '')));
  $footerBrandName = trim((string) (array_key_exists('brand_name', $footerSettings) ? $footerSettings['brand_name'] : ($settings['brand_name'] ?? 'Portman Agro'))) ?: 'Portman Agro';
  $footerDescription = trim((string) (array_key_exists('footer_description', $footerSettings) ? $footerSettings['footer_description'] : ($settings['footer_description'] ?? '')));
  $footerSocialLinks = [
    ['platform' => 'facebook', 'label' => 'Facebook', 'url' => trim((string) (array_key_exists('fb_url', $footerSettings) ? $footerSettings['fb_url'] : ($settings['fb_url'] ?? '')))],
    ['platform' => 'x', 'label' => 'X', 'url' => trim((string) (array_key_exists('twitter_url', $footerSettings) ? $footerSettings['twitter_url'] : ($settings['twitter_url'] ?? '')))],
    ['platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => trim((string) (array_key_exists('linkedin_url', $footerSettings) ? $footerSettings['linkedin_url'] : ($settings['linkedin_url'] ?? '')))],
    ['platform' => 'instagram', 'label' => 'Instagram', 'url' => trim((string) (array_key_exists('instagram_url', $footerSettings) ? $footerSettings['instagram_url'] : ($settings['instagram_url'] ?? '')))],
  ];
  $hasFooterSocialLinks = collect($footerSocialLinks)->contains(fn ($social) => $social['url'] !== '');
  $footerLogo = trim((string) (array_key_exists('footer_logo', $footerSettings) ? $footerSettings['footer_logo'] : ($settings['footer_logo'] ?? '')));
  $storeLogo = trim((string) (array_key_exists('store_logo', $footerSettings) ? $footerSettings['store_logo'] : ($settings['store_logo'] ?? '')));
  if ($footerLogo !== '' && !str_contains($footerLogo, 'placehold.co')) {
    $footerLogoUrl = getImageUrl($footerLogo);
  } elseif ($storeLogo !== '' && !str_contains($storeLogo, 'placehold.co')) {
    $footerLogoUrl = getImageUrl($storeLogo);
  } else {
    $footerLogoUrl = asset('themes/default/assets/portmanagro/image/No-Background-logo.png');
  }

  $footerMenuModel = \App\Models\Menu::where(function ($q) {
      $q->where('position', 'footer')
        ->orWhere('position', 'Footer')
        ->orWhere('name', 'Footer');
    })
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
        <p>{{ $footerDescription }}</p>
        @if($hasFooterSocialLinks)
          <div class="footer-social-links" role="group" aria-label="Social media links" style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:16px">
            @foreach($footerSocialLinks as $social)
              @if($social['url'] !== '')
                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;flex:0 0 36px;margin:0;border:1px solid rgba(255,255,255,.35);border-radius:50%;color:inherit">
                  @if($social['platform'] === 'facebook')
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.8 8.5h2.1V5.1c-.36-.05-1.6-.16-3.04-.16-3 0-5.05 1.83-5.05 5.2V13H4.5v3.8h3.3V24h4v-7.2h3.3l.52-3.8H11.8v-2.5c0-1.1.3-2 2-2z" transform="translate(0 -1)"/></svg>
                  @elseif($social['platform'] === 'x')
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.636 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932zM17.61 20.744h2.039L6.486 3.144H4.298z"/></svg>
                  @elseif($social['platform'] === 'linkedin')
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.35V9h3.414v1.561h.049c.476-.9 1.637-1.85 3.37-1.85 3.602 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.124 2.062 2.062 0 0 1 0 4.124zM7.119 20.452H3.554V9h3.565v11.452z"/></svg>
                  @elseif($social['platform'] === 'instagram')
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".75" fill="currentColor" stroke="none"/></svg>
                  @endif
                </a>
              @endif
            @endforeach
          </div>
        @endif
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
        @foreach($footerPhones as $phoneItem)
          @if($phoneItem['href'] !== '')
            <a href="tel:{{ $phoneItem['href'] }}">{{ $phoneItem['number'] }}</a>
          @else
            <a href="{{ url('/contact') }}">{{ $phoneItem['number'] }}</a>
          @endif
        @endforeach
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
