@php
  $seoSettings = \App\Models\Setting::allCached();
  $globalMetaTitle = trim((string) ($seoSettings['meta_title'] ?? ''));
  $globalMetaKeywords = trim((string) ($seoSettings['meta_keyword'] ?? ''));
  $globalMetaDescription = trim((string) ($seoSettings['meta_description'] ?? ''));
  $seoSiteName = trim((string) ($seoSettings['brand_name'] ?? 'Portman Agro')) ?: 'Portman Agro';

  $seoExplicitTitle = trim((string) ($seoTitle ?? ''));
  $seoPrefix = trim((string) ($seoPagePrefix ?? ''));

  if ($seoExplicitTitle !== '') {
    $resolvedSeoTitle = $seoExplicitTitle;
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
@endphp
<title>{{ $resolvedSeoTitle }}</title>
@if($resolvedSeoKeywords !== '')
  <meta name="keywords" content="{{ $resolvedSeoKeywords }}">
@endif
@if($resolvedSeoDescription !== '')
  <meta name="description" content="{{ $resolvedSeoDescription }}">
@endif
