@php
  $catFilter = isset($categoryFilter) ? $categoryFilter : (isset($category) && $category instanceof \App\Models\ProductCategory ? $category->category_name : null);
  $curCat = isset($currentCategory) ? $currentCategory : (isset($category) && $category instanceof \App\Models\ProductCategory ? $category : null);
@endphp
@include('themes.default.products', [
    'currentCategory' => $curCat,
    'categoryFilter'  => $catFilter,
])
