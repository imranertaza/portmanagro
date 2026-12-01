@php
  $catFilter = isset($categoryFilter) ? $categoryFilter : (isset($currentCategory) && $currentCategory instanceof \App\Models\ProductCategory ? $currentCategory->category_name : null);
  $curCat = isset($currentCategory) && $currentCategory instanceof \App\Models\ProductCategory ? $currentCategory : null;
@endphp
@include('themes.default.products', [
    'currentCategory' => $curCat,
    'categoryFilter'  => $catFilter,
])
