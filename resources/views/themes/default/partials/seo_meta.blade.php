@php
  $seoSettings = \App\Models\Setting::allCached();
  $globalMetaTitle = trim((string) ($seoSettings['meta_title'] ?? ''));
  $globalMetaKeywords = trim((string) ($seoSettings['meta_keyword'] ?? ''));
  $globalMetaDescription = trim((string) ($seoSettings['meta_description'] ?? ''));
  $seoSiteName = trim((string) ($seoSettings['brand_name'] ?? 'Portman Agro')) ?: 'Portman Agro';

  $seoExplicitTitle = trim((string) ($seoTitle ?? ''));
  $seoPrefix = trim((string) ($seoPagePrefix ?? ''));
  $strictFallback = !empty($seoStrictFallback);

  if ($seoExplicitTitle !== '') {
    $resolvedSeoTitle = $seoExplicitTitle;
  } elseif ($strictFallback) {
    $resolvedSeoTitle = $globalMetaTitle;
  } elseif ($seoPrefix !== '') {
    $resolvedSeoTitle = $seoPrefix . ' – ' . ($globalMetaTitle !== '' ? $globalMetaTitle : $seoSiteName);
  } else {
    $resolvedSeoTitle = $globalMetaTitle !== '' ? $globalMetaTitle : "{$seoSiteName} – Natural Honey, Nuts & Healthy Foods";
  }

  $resolvedSeoKeywords = trim((string) ($seoKeywords ?? '')) !== ''
    ? trim((string) $seoKeywords)
    : $globalMetaKeywords;

  $resolvedSeoDescription = trim((string) ($seoDescription ?? '')) !== ''
    ? trim((string) $seoDescription)
    : $globalMetaDescription;

  $includeOg = !empty($seoIncludeOg);
  $globalOgTitle = trim((string) ($seoSettings['og_title'] ?? ''));
  $globalOgDescription = trim((string) ($seoSettings['og_description'] ?? ''));
  $globalOgImage = trim((string) ($seoSettings['og_image'] ?? ''));
  $globalOgType = trim((string) ($seoSettings['og_type'] ?? ''));
  $globalOgWidth = trim((string) ($seoSettings['og_image_width'] ?? ''));
  $globalOgHeight = trim((string) ($seoSettings['og_image_height'] ?? ''));

  $pageOgTitle = trim((string) ($seoOgTitle ?? ''));
  $resolvedOgTitle = $pageOgTitle !== ''
    ? $pageOgTitle
    : ($seoExplicitTitle !== '' ? $seoExplicitTitle : ($globalOgTitle !== '' ? $globalOgTitle : $globalMetaTitle));

  $pageOgDescription = trim((string) ($seoOgDescription ?? ''));
  $resolvedOgDescription = $pageOgDescription !== ''
    ? $pageOgDescription
    : (trim((string) ($seoDescription ?? '')) !== '' ? trim((string) $seoDescription) : ($globalOgDescription !== '' ? $globalOgDescription : $globalMetaDescription));

  $pageOgImage = trim((string) ($seoOgImage ?? ''));
  $rawOgImage = $pageOgImage !== '' ? $pageOgImage : $globalOgImage;
  $resolvedOgImage = ($rawOgImage !== '' && !str_contains($rawOgImage, 'placehold.co'))
    ? (str_starts_with($rawOgImage, 'http://') || str_starts_with($rawOgImage, 'https://') ? $rawOgImage : getImageUrl($rawOgImage))
    : '';
@endphp
<title>{{ $resolvedSeoTitle }}</title>
@if($resolvedSeoKeywords !== '')
  <meta name="keywords" content="{{ $resolvedSeoKeywords }}">
@endif
@if($resolvedSeoDescription !== '')
  <meta name="description" content="{{ $resolvedSeoDescription }}">
@endif
@if($includeOg)
  @if($globalOgType !== '')
    <meta property="og:type" content="{{ $globalOgType }}">
  @endif
  @if($resolvedOgTitle !== '')
    <meta property="og:title" content="{{ $resolvedOgTitle }}">
  @endif
  @if($resolvedOgDescription !== '')
    <meta property="og:description" content="{{ $resolvedOgDescription }}">
  @endif
  @if($resolvedOgImage !== '')
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    @if($globalOgWidth !== '')
      <meta property="og:image:width" content="{{ $globalOgWidth }}">
    @endif
    @if($globalOgHeight !== '')
      <meta property="og:image:height" content="{{ $globalOgHeight }}">
    @endif
  @endif
@endif
