@php
  $catFilter = isset($categoryFilter) ? $categoryFilter : (isset($categories) && $categories instanceof \App\Models\ProductCategory ? $categories->category_name : (isset($currentCategory) ? $currentCategory->category_name : null));
  $curCat = isset($currentCategory) ? $currentCategory : (isset($categories) && $categories instanceof \App\Models\ProductCategory ? $categories : null);
@endphp
@include('themes.default.products', [
    'currentCategory' => $curCat,
    'categoryFilter'  => $catFilter,
])
