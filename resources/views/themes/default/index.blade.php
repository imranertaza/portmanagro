<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('themes.default.partials.seo_meta')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('themes/default/assets/css/portman-template.css') }}">
  <link rel="icon" href="{{ asset('themes/default/assets/portmanagro/image/favicon.ico') }}" type="image/x-icon">
</head>

<body data-pg="home">
  <div id="hdr">
    @include('themes.default.partials.header')
  </div>

  </header>

  <main>
    @php
      $heroSlides = ($heroSlides ?? \App\Models\Slider::getByPlacement('banner_section'))->values();
    @endphp
    @if($heroSlides->isNotEmpty())
      <section class="hero" id="hero-slider" aria-label="Featured banners">
        <div class="hero-track" id="hero-track">
          @foreach($heroSlides as $slideIdx => $slide)
            @php
              $slideTitle = trim((string) ($slide->title ?? ''));
              $slideSubtitle = trim((string) ($slide->subtitle ?? ''));
              $slideDescription = trim((string) ($slide->description ?? ''));
              $slideButtonText = trim((string) ($slide->button_text ?? ''));
              $slideRawLink = trim((string) ($slide->link ?? ''));
              $slideHref = '#';
              $slideExternal = false;
              if ($slideRawLink !== '' && $slideRawLink !== '#') {
                if (str_starts_with($slideRawLink, 'http://') || str_starts_with($slideRawLink, 'https://')) {
                  $slideHref = $slideRawLink;
                  $linkHost = parse_url($slideHref, PHP_URL_HOST);
                  $slideExternal = !empty($linkHost) && strtolower($linkHost) !== strtolower((string) request()->getHost());
                } else {
                  $slideHref = url($slideRawLink);
                }
              }
              $slideImgUrl = trim((string) ($slide->image_url ?? ''));
            @endphp
            <div class="hero-slide{{ $slideIdx === 0 ? ' is-active' : '' }}" data-slide-index="{{ $slideIdx }}">
              <div class="wrap">
                <div class="hero-content">
                  @if($slideSubtitle !== '')
                    <span class="hero-eyebrow" data-anim="subtitle">{{ $slideSubtitle }}</span>
                  @endif
                  @if($slideTitle !== '')
                    @if($slideIdx === 0)
                      <h1 data-anim="title">{{ $slideTitle }}</h1>
                    @else
                      <h2 class="hero-title" data-anim="title">{{ $slideTitle }}</h2>
                    @endif
                  @endif
                  @if($slideDescription !== '')
                    <p data-anim="desc">{{ $slideDescription }}</p>
                  @endif
                  @if($slideButtonText !== '')
                    <a class="btn primary" data-anim="cta" href="{{ $slideHref }}" @if($slideExternal) target="_blank"
                    rel="noopener noreferrer" @endif>{{ $slideButtonText }}</a>
                  @endif
                </div>
                <div class="hero-art">
                  <div class="disc" aria-hidden="true"></div>
                  <div class="disc in" aria-hidden="true"></div>
                  @if($slideImgUrl !== '')
                    <div class="hero-img-frame">
                      <img class="hero-slide-img" data-anim="image" src="{{ $slideImgUrl }}"
                        alt="{{ $slideTitle !== '' ? $slideTitle : 'Banner slide ' . ($slideIdx + 1) }}"
                        loading="{{ $slideIdx === 0 ? 'eager' : 'lazy' }}">
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>

        @if($heroSlides->count() > 1)
          <button type="button" class="hero-arrow hero-prev" id="hero-prev" aria-label="Previous slide">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 18l-6-6 6-6" />
            </svg>
          </button>
          <button type="button" class="hero-arrow hero-next" id="hero-next" aria-label="Next slide">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 18l6-6-6-6" />
            </svg>
          </button>
          <div class="hero-dots" id="hero-dots" role="tablist" aria-label="Slide pagination">
            @foreach($heroSlides as $slideIdx => $slide)
              <button type="button" class="hero-drop{{ $slideIdx === 0 ? ' active' : '' }}" data-slide="{{ $slideIdx }}"
                aria-label="Go to slide {{ $slideIdx + 1 }}"
                aria-selected="{{ $slideIdx === 0 ? 'true' : 'false' }}"></button>
            @endforeach
          </div>
        @endif
      </section>
    @endif

    <div class="perks">
      <div class="wrap">
        <div class="perk"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="2">
              <path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z" />
              <circle cx="7" cy="18" r="1.5" />
              <circle cx="17" cy="18" r="1.5" />
            </svg></i>
          <div>
            <h4>Fast delivery</h4><span>Across the country</span>
          </div>
        </div>
        <div class="perk"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="2">
              <path d="M12 21c-6-3-8-8-8-13l8-4 8 4c0 5-2 10-8 13z" />
              <path d="M9 12l2 2 4-4" />
            </svg></i>
          <div>
            <h4>Quality checked</h4><span>Tested in every batch</span>
          </div>
        </div>
        <div class="perk"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="2">
              <path d="M20 4C9 4 4 9 4 17c0 1 .2 2 .5 3C13 20 20 15 20 4zM4 20c3-5 6-8 10-10" />
            </svg></i>
          <div>
            <h4>No additives</h4><span>Nothing added, ever</span>
          </div>
        </div>
        <div class="perk"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
              stroke-width="2">
              <rect x="3" y="6" width="18" height="13" rx="2" />
              <path d="M3 10h18" />
            </svg></i>
          <div>
            <h4>Secure payment</h4><span>Card, mobile &amp; cash on delivery</span>
          </div>
        </div>
      </div>
    </div>

    @php
      $bestSellingSection = $bestSellingSection ?? (getSection('home_best_selling') ?? (getSection('best_selling') ?? []));
      $bestSellingTitle = !empty($bestSellingSection['title']) ? $bestSellingSection['title'] : 'Best selling products';
      $bestSellingSubtitle = !empty($bestSellingSection['subtitle']) ? $bestSellingSection['subtitle'] : null;
      $bestSellingBadge = !empty($bestSellingSection['badge']) ? $bestSellingSection['badge'] : null;

      $bestSellingProducts = $bestSellingProducts ?? \Illuminate\Support\Facades\Cache::remember('home_best_selling_products', 3600, function () use ($bestSellingSection) {
        $bestSellingIds = is_array($bestSellingSection['product_ids'] ?? null) ? array_values(array_filter($bestSellingSection['product_ids'])) : [];

        $relations = ['categories', 'special', 'images', 'freeDelivery', 'description'];

        if (!empty($bestSellingIds)) {
          $loadedProducts = \App\Models\Product::with($relations)
            ->whereIn('id', $bestSellingIds)
            ->where('status', 1)
            ->get()
            ->keyBy('id');

          $products = collect($bestSellingIds)->map(fn($id) => $loadedProducts->get($id))->filter()->values();
          if ($products->isNotEmpty()) {
            return $products;
          }
        }

        return \App\Models\Product::active()
          ->whereHas('categories', function ($q) {
            $q->active();
          })
          ->with($relations)
          ->orderBy('sort_order', 'asc')
          ->latest('id')
          ->take(8)
          ->get();
      });

      $allActiveProducts = $bestSellingProducts;

      $productsJs = $allActiveProducts->map(function ($p, $idx) {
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

        $discountTag = ($hasDiscount && $p->price > 0)
          ? round((($p->price - $specialPrice) / $p->price) * 100) . '% off'
          : null;

        $tag = null;
        $isGreen = false;
        if ($p->is_new) {
          $tag = 'NEW';
          $isGreen = true;
        } elseif ($discountTag) {
          $tag = $discountTag;
        } elseif ($p->featured) {
          $tag = 'Featured';
          $isGreen = true;
        }

        $fallbackImgUrl = asset('assets/images/default.png');
        $imgUrl = $p->main_image_url ?: $fallbackImgUrl;

        return [
          'id' => $p->id,
          'n' => $p->name,
          'c' => $catName,
          'p' => $displayPrice,
          'o' => $oldPrice,
          's' => $iconRef,
          'img' => $imgUrl,
          'bg' => $bg,
          't' => $tag,
          'g' => $isGreen ? 1 : 0,
          'is_new' => (bool) $p->is_new,
          'discount_tag' => $discountTag,
          'featured' => (bool) $p->featured,
          'has_options' => $p->productOptions && $p->productOptions->isNotEmpty(),
        ];
      })->values();

      $categoriesList = $productCategories ?? ($categories ?? null);
      if ($categoriesList === null) {
        $categoriesList = \Illuminate\Support\Facades\Cache::remember('home_shop_by_category_list', 3600, function () {
          return \App\Models\ProductCategory::active()
            ->where(function ($q) {
              $q->whereNull('parent_id')->orWhere('parent_id', 0);
            })
            ->with('icon')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        });
      }
    @endphp

    <section class="block">
      <div class="wrap">
        <div class="sec-head">
          <h2>Shop by category</h2>
        </div>
        <div class="cats">
          @forelse($categoriesList as $category)
            @php
              $colorIndex = ($loop->index % 4) + 1;
              $defaultIcons = ['jar', 'bag', 'pack', 'bottle'];
              $iconRef = $defaultIcons[$loop->index % 4];
              if (!empty($category->icon_class) && !str_contains($category->icon_class, ' ')) {
                $iconRef = ltrim($category->icon_class, '#');
              }
              $catUrl = \Illuminate\Support\Facades\Route::has('category.show')
                ? route('category.show', $category->slug ?: $category->id)
                : url('/products?cat=' . urlencode($category->category_name));
            @endphp
            <a class="cat c{{ $colorIndex }}" href="{{ $catUrl }}" @if(!empty($category->bg_color))
            style="background: {{ $category->bg_color }}" @endif>
              @if(!empty($category->image))
                <img src="{{ getImagePath($category->image) }}" alt="{{ $category->category_name }}"
                  style="position:absolute;right:10px;top:14px;width:120px;height:120px;object-fit:contain;opacity:.9;pointer-events:none;">
              @elseif(!empty($category->icon_class) && str_contains($category->icon_class, '<svg'))
                {!! $category->icon_class !!}
              @elseif(!empty($category->icon_class) && str_contains($category->icon_class, ' '))
                <i class="{{ $category->icon_class }}"
                  style="font-size:48px;position:absolute;right:20px;top:20px;opacity:.8"></i>
              @else
                <svg>
                  <use href="#{{ $iconRef }}" />
                </svg>
              @endif
              <h3>{{ $category->category_name }}</h3>
              @if(!empty($category->description))
                <span>{{ \Illuminate\Support\Str::limit($category->description, 50) }}</span>
              @elseif(!empty($category->meta_description))
                <span>{{ \Illuminate\Support\Str::limit($category->meta_description, 50) }}</span>
              @endif
            </a>
          @empty
            <div class="empty-state"
              style="grid-column: 1 / -1; text-align: center; padding: 40px 20px; color: var(--muted);">
              <p>No categories available at the moment.</p>
            </div>
          @endforelse
        </div>
      </div>
    </section>

    <section class="block" id="shop">
      <div class="wrap">
        <div class="sec-head">
          <div>
            @if(!empty($bestSellingBadge))
              <span class="tag g"
                style="position:static;display:inline-block;margin-bottom:8px;font-size:11px;padding:3px 10px;text-transform:uppercase;letter-spacing:0.5px;">{{ $bestSellingBadge }}</span>
            @endif
            <h2>{{ $bestSellingTitle }}</h2>
            @if(!empty($bestSellingSubtitle))
              <p style="color:var(--muted);font-size:15px;margin-top:6px;max-width:650px;line-height:1.5;">
                {{ $bestSellingSubtitle }}</p>
            @endif
          </div>
          <a href="{{ url('/products') }}">View all products</a>
        </div>
        <div class="grid" id="products">
          @forelse($bestSellingProducts->take(8) as $product)
            @php
              $firstCat = $product->categories->first();
              $catName = $firstCat ? $firstCat->category_name : 'General';
              $specialPrice = $product->special_price;
              $hasDiscount = $specialPrice !== null && $specialPrice < $product->price;
              $displayPrice = $hasDiscount ? (float) $specialPrice : (float) $product->price;
              $oldPrice = $hasDiscount ? (float) $product->price : null;

              $palettes = ['#FBE7C4', '#FDF1D6', '#EADFCB', '#F1E6D2', '#D8EDD8', '#E3F2E1', '#D5EFFA', '#FFF4D6'];
              $bg = $palettes[$loop->index % count($palettes)];

              $defaultIcons = ['jar', 'bag', 'pack', 'bottle'];
              $iconRef = $defaultIcons[$loop->index % 4];
              if ($firstCat && !empty($firstCat->icon_class) && !str_contains($firstCat->icon_class, ' ')) {
                $iconRef = ltrim($firstCat->icon_class, '#');
              }

              $discountTag = ($hasDiscount && $product->price > 0)
                ? round((($product->price - $specialPrice) / $product->price) * 100) . '% off'
                : null;
              $featuredTag = (!$discountTag && $product->featured) ? 'Featured' : null;

              $productUrl = url('/product-details/' . $product->id);
              $fallbackImageUrl = asset('assets/images/default.png');
              $imageUrl = $product->main_image_url ?: $fallbackImageUrl;
            @endphp
            <article class="card">
              <a class="pic" href="{{ $productUrl }}" style="background: {{ $bg }}">
                @if($product->is_new)
                  <span class="tag g">NEW</span>
                @endif
                @if($discountTag)
                  <span class="tag" style="{{ $product->is_new ? 'left:auto;right:14px;' : '' }}">{{ $discountTag }}</span>
                @elseif($featuredTag && !$product->is_new)
                  <span class="tag g">{{ $featuredTag }}</span>
                @endif
                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy"
                  onerror="this.onerror=null;this.src='{{ $fallbackImageUrl }}';">
              </a>
              <div class="info">
                <small>{{ $catName }}</small>
                <h3><a href="{{ $productUrl }}">{{ $product->name }}</a></h3>
                <div class="stars">★★★★★<em>({{ 20 + $product->id * 13 }})</em></div>
                <div class="buy">
                  <span
                    class="price">{{ format_taka($displayPrice) }}@if($oldPrice)<s>{{ format_taka($oldPrice) }}</s>@endif</span>
                  <button class="add" data-id="{{ $product->id }}">Add to cart</button>
                </div>
              </div>
            </article>
          @empty
            <p>No products available at the moment.</p>
          @endforelse
        </div>
      </div>
    </section>

    <section class="promo" id="offer">
      <div class="wrap">
        <div class="box">
          <div class="txt">
            <h2>Honey harvest sale: 20% off all raw honey</h2>
            <p>Fresh from this season’s harvest. Stock up while the offer lasts.</p>
            <a class="btn" href="{{ url('/products') }}?cat=Honey">Shop honey</a>
          </div>
          <div class="art"><b>20%<small>off this week</small></b></div>
        </div>
      </div>
    </section>

    <section class="block" id="story">
      <div class="wrap">
        <div class="story">
          <div class="vis"><img
              src="data:image/png;base64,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"
              alt="Portman Dairy &amp; Agro logo"></div>
          <div>
            <h2>Grown on our land. Packed by our hands.</h2>
            <p>Portman Dairy &amp; Agro works directly with local farmers and beekeepers, so what reaches your table is
              honest, fresh and traceable.</p>
            <ul>
              <li>Sourced directly from farms</li>
              <li>Packed in small batches</li>
              <li>No preservatives or artificial colours</li>
            </ul>
            <a class="btn primary" href="{{ url('/about') }}">Read our story</a>
          </div>
        </div>
      </div>
    </section>

    @php
      $customerTestimonials = $customerTestimonials ?? ($testimonials ?? \App\Models\CustomerTestimonial::active()->orderBy('sort_order', 'asc')->latest('id')->get());
    @endphp

    @if($customerTestimonials && $customerTestimonials->isNotEmpty())
      <section class="block" id="testimonials">
        <div class="wrap">
          <div class="sec-head">
            <h2>What Customers Say</h2>
          </div>
          <div class="reviews">
            @foreach($customerTestimonials as $testimonial)
              <div class="rev">
                <div class="stars"
                  style="color: var(--orange, #f59e0b); font-size: 15px; letter-spacing: 2px; margin-bottom: 8px;">
                  {{ str_repeat('★', (int) ($testimonial->rating ?? 5)) }}<span
                    style="color: #d1d5db; letter-spacing: 2px;">{{ str_repeat('★', max(0, 5 - (int) ($testimonial->rating ?? 5))) }}</span>
                </div>
                <p>{{ $testimonial->quote }}</p>
                <div style="display: flex; align-items: center; gap: 12px; margin-top: 14px;">
                  @if($testimonial->avatar_url)
                    <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->name }}"
                      style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex-shrink: 0; border: 1px solid rgba(0,0,0,0.06);"
                      loading="lazy">
                  @else
                    <div
                      style="width: 44px; height: 44px; border-radius: 50%; background: #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                      {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                    </div>
                  @endif
                  <div>
                    <b
                      style="display: block; font-family: 'Montserrat', sans-serif; font-size: 15px; line-height: 1.3;">{{ $testimonial->name }}</b>
                    @if($testimonial->designation)
                      <span
                        style="display: block; font-size: 13px; color: var(--muted, #6b7280);">{{ $testimonial->designation }}</span>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    <section class="news">
      <div class="wrap">
        <div>
          <h2>Get 10% off your first order</h2>
          <p>Join our list for new arrivals and seasonal offers.</p>
        </div>
        <form id="newsletterForm" action="{{ route('newsletter.subscribe') }}" method="POST" style="flex-wrap: wrap;">
          @csrf
          <div style="display:none !important; position:absolute; left:-9999px;">
            <input type="text" name="b_extra_field" tabindex="-1" autocomplete="off">
          </div>
          <input type="email" name="email" id="newsletterEmail" placeholder="Your email address"
            aria-label="Email address" required autocomplete="email">
          <button type="submit" id="newsletterSubmitBtn" class="btn primary">Subscribe</button>
          <div id="newsletterFeedback"
            style="width: 100%; display: none; margin-top: 8px; font-size: 14px; font-weight: 600; line-height: 1.4;">
          </div>
        </form>
      </div>
    </section>
  </main>

  <div id="ftr">
    @include('themes.default.partials.footer')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/motion@latest/dist/motion.js"></script>
  <script>
    const LOGO = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAecAAACoCAYAAADadCZZAAAABHNCSVQICAgIfAhkiAAAABl0RVh0U29mdHdhcmUAZ25vbWUtc2NyZWVuc2hvdO8Dvz4AAABhaVRYdENyZWF0aW9uIFRpbWUAAAAAAOCmsOCmrOCmv+CmrOCmvuCmsCAwOCDgpqjgpq3gp4fgpq7gp43gpqzgprAgMjAyNiAwNjowNzowMyDgpoXgpqrgprDgpr7gprngp43gpqOsx/TRAAAgAElEQVR4nOydd3hUVfrHv3dapiSZTHpvhBpCDTU06ShNQUBFRUEUFawrutZdFFn4KSuiKOtaEKSoFIHQCUggISGhJKEFSEjvySQzk+n390dMFsjcOzOZCpzP8+RB5557zjsp873nPW+haJqmQSAQCAQCwW3guNoAAoFAIBAIt0PEmUAgEAgEN4OIM4FAIBAIbgYRZwKBQCAQ3AwizgQCgUAguBk8Vxtw30EbIT+7C00XD8OgqgdPGgyfAbMgiR3sassIBAKB4CZQJJXKedBGPUq3vAZlfmq7awFjX4Fv0jznG0UgEAgEt4O4tZ1IfdpGk8IMANVHvoSmKt/JFhEIBALBHSHi7EQaMrcxX6SNaDy323nGEAgEAsFtIeLsJPSKGujk5axjNNXXnWQNgUAgENwZIs5OgtapzY4xas2PIRAIBMK9DxFnJ8HzCgBAsY/x9HOOMQQCgUBwa4g4OwmK5wG+TyjrGGF4gpOsIRAIBII7Q8TZiXh2GW7m+ggnWUIgEAgEd4aIsxPx7D6a8ZpHQCcI/KKcaA2BQCAQ3BUizk5EHNUfPO9gk9e8ek5wsjUEAoFAcFeIODsTigPPrqZd1+Zc3gQCgUC4fyDi7GRM1dDmCr3hEdTVBdYQCAQCwR0h4uxkhKHdAQAUVwCepx8orgAeQZ0Bij3NikAgEAj3D6TxhZOhjXqorp+GQS2HUa0AVyQFzycEovBerjaNQCAQCG4CaRnpZMq2/Q2KK8favR48/Z+Q977ifIMIBAKB4HYQcXYy4piB8BnwKPjSEFBcPowaBTTVBeB5B7raNAKBQCC4CUScnYi2thC6uiLIs7dDW1cMWq8BVySFwC8Ski4j4BEYB65I6mozCQQCgeBiyJmzk1AVZKDkl8Wg9VrGMYKAWETN3wCOh8SJlhEIBALB3SDR2k6ict+/WIUZALTVN1Cb+l/oGkph1KqcZBmBQCAQ3A2yc7YjekUt1GV50NUVQVdfCl1D2V//lsJoQcvIO+HwReBJg8D3CYXANxIeQZ3hEdQZgoBO4AjEDngHBAKBQHAHiDh3ENqgg7okB82luVCX5kBdmgudvMJJq1Pgy8IgiugNcVR/iKL7Q+Ab6aS1CQQCgeBoiDhbgV5ZC2V+KpRXT0B5PR1GrdLVJrXB8wqAOGYgPLs9AElcEjh8oatNIhAIBEIHIeJsBoOqHo0X9qIx9wDUZRcB2uhqk8zC4QshiUuCZ/cx8Ow2Chy+yNUmtXgVaCP40hBSDY1AIBDMQMTZFLQRqoJMyM/vRtPFw6D1Gldb1GE4HhJ495wIn8SZ8Aju5vT1G3OSUZOyDrr6EgAA3ycUAeNehVePcU63hUAgEO4W3EOcaSMU+alQF58HOFxIYgdDFNXP6WYYNUo0nNmG+oxt0Dc66/zYeYjCE+AzcA684ieA4nAdvl7Vgf9DffomE1cohM74lLTJJBAIBAZcLs5GdRNKNr+C5qKzt70uiRuKkEeWO6Uoh6FZjvrTm9GQsQWGZrnD13M1fJ9QyAY/AZ/+M0HxBA5Zoz7tZ1Qd/JzxOlcsQ6fX9jtsfQKBQLibcbk4l259HYrLKSavCQJiEfXsj+AIvRyytkHVgLrU79GQ9bsD8oop8Dz9wJOGgC8NAs87GEaNAvKzOxnvCJm+DEatEnplPQyqBhiUtdA3VkFTfQNGjcLO9gE872D4DXsG0v4z7LqT1snLUbB2utm87shn/gtRpPM9JAQCgeDuuLR8p7a2kFGYgZaiHOW7PkLY7M/sui5tNKDhzK+oTVkHg7rR9gkpDgR+URCG9oAwrGfLv8FdQfE8bhvWXHyORZwpePd6EKBM14XRySugrb4OTWU+NJVXoSrIhF5RY5PZ+sYKVCZ/ivqMLQic8CYkcUNtmq+VmpSvzQozABgtGEMgEAj3Iy4VZ03FVbNjFJePQlWYCXH0ALusqSrIQNX+VdBUXbNpHp7ED5LOSZB0Hg5Jp8HgeHiavYcr9mG8xhGIGYUZAPjSYPClwZDEJbW9pq0pgPLGaagKMqEqzIRR3WTdm7hlnpJNL0ESl4TACW9C4B/doXkAQFtXhMYLyeYHUhwIg7p0eB0CgUC4l3GpOHOE5gUNAKoPf4moBRtsWsugrENl8qdouni4w3PwvIMh7T0Znl1HQhjag1VMTcEVyxivWfq9uBWBfwwE/jGQDZwD2qCD8topNObug/LK8Q5VJFNeO4nCgkz4jXwOvknPdMjVXXt8vUXpZl7x48CV+Fo9P4FAINwPuFScRRF9wBFIzBbzUJfmQHk9DZJOQzq0juLqcVT+sQx6Za3V91JcPjy7jIC038Mt61spyLfCFXq13G9CvGxtdkFx+fDsOhKeXUfCqFVBcTkF8rO7oCrMtGoe2qBFzdGvoLh0FMHT/wmPwDiL71WXXURjzj6z4/jSYARO/JtVdhEIBML9hMsDwmpTv0fNkS/NjhOGdEfUcxutEkejVomqA59Bnr3Daru4Yp+WiOZ+j9h1h3dt1QMwqBravS4KT0DkfNu8A6ZQl19CfdpGNOUdBG3UW3UvxeXDf9Qi+CbNM1s4hDZocfM/c6GpzGcd5xHcDWFzPm8pRkIgEAgEk7i8n7Nf0jxoK/PRmLufdZy6/BLk5/6AtO90i+ZVl11E2W9L24pfWArP0w+yoU/DJ3GmQyprccU+JsXZkjPrjiAM6Y6QRz5BwNglLelimVstdnnTBh2qj6yBqugsQh5eZjKtjdZrWiLL1Y3QNZQzzsXx8IRv0tPwHfIUSZ8iEAgEM7h85wwAoGnUnfyxJcqXZXfH8ZAgetGvZnddjTn7UPHHP6yq7MUV+8Bv5PPw6fdwuyhre1L0w7PtcroBwKvHWIQ+usph67aib6pCTco6yM/9YVUpUr5PGEJnrYIwpHubGAtk4Sj7bSmaLh6BbNBjkPZ7BKWbX4GuobTtPq5ICp+BcyAb9JhTctYJBALhXsDlO2cAAEXBd9gz8Iofh5qUdS27aBPC4dl5OGDQo+bYOnh2GQFhaPztA2gjqo+uRV3qjwAsfOagOPBJnAn/B150ingwRWw7aud8JzyvQARP/RCywY+j+tAXUF47adF9uoZSFH0/D+Ko/lDeOA3QRgj8ouD/wCJwRT6oP/0LdPWlCH98DW5+Pw9GtQLevR5E4IQ3WAPhCAQCgdAe99g534GuvgS1f34H+fndbSItG/Q4vLqPQemvf4NRo0TgxDfB9w6GqiADXE8/eHYbjeoD/wfF1T8tXkcU0QdBD74Nj+Cujnor7ajY/U+TZ+CywXMROOENp9nRiuLKcVTu+dimnGnZ4CfAFctQc3QtZIPnQtI5CRyegBQYIRAIhA7iluLciqbiMsp3fQSepz8CRr+Ioh/mgyuWIWT6P1Fz7BuobmZ1aF4OX4iA8a/Dp/9Mp3dIqj6yBnWpP7R73W/k8/Af9YJTbWnFoG5E1f5VaDy/p8Nz+AyYDYqiUJ+xFTEv74DAL8qOFhIIBML9hXu4tRnwCO6GqOc2wqCsQ9F/nwZX7IOQaf9A2e/vdHin1xogJfCPsbO1lsEVmXZrc21MpbIFrtAbIdOXwTt+PCp2L4O+qdrqORoytyJ42kcQhnQDR+D6FpUEAoFwN9PxpF0nQXF4aC7Jgb6pBkFTP0TZzg86JswUB75J8xA5/yeXCTPg+jNnNiSdhyP6+S0QRyd26P6aI18i8tnvwfMKtLNlBAKBcH/h9uIMAJJOgxE0+V3Is37vUCtHjkCCsDmrETD2FVBcvgMstBxmcXbdzvlWuBJfhD/5DWRDnrT6Xr2iFuryyw6wikAgEO4v7gpx5ggkEEX0QdPFI1bfy5eGIPLZH+DZZYQDLLMepsjljpTvdBQUh4vA8a8jdOYKcPhCq+7taH1vAoFAIPwPtz5zvpXm0hxYnB71F6LwBITOWQ2exM8xRnUAd3Zr3wnHwxO0QWfxeIrDhTC8lwMtIhAIhPuDu0aceR3IlfUdNt+lwqxrKIW6NA/a2pvQNZS1fZmi+MfnwBV5gSOSgu8T2vblERgHYWg8a0crR6CpzEfZr0tBGw0W30MbDWjI3Aa/Ec850DICgUC493HrVKpboY16XP9snMnSl0xwBBJEzPsPhCHdHWjZ/9DWFUOZnwrl9TSoS3OsstUcfJ8wiCJ6QxI3FJK4JIeKtV5Rg5v/ebJD5/sAhdBZq+DVfYzd7SIQCIT7hbtGnOvTN6HqwP9ZfR9P4ofI+T+CLwt3gFUtgtx4fjea8g5CW3vTIWu0g+JAFJ4A74RJ8Oo50a6VzYy6ZhT/uADqsosdnoPDFyHy2R+cWtyFQCAQ7iXuCnFuLj6P4h8XWN1VqRWBbyQi5/9otzKStNGApryDaDjz2191sl33LaS4Anh2HQnZoDm2V+SijSjd9iYUl1NstosvDUbkcxvd6rzf0dy4cQO//vqrTXNwOBxIJBJIJBJ4enrCy8sLUVFRiI2NBZ/v2kwDAoHgPNxenA3KOhSufxz6xkqb5hGG9UTE0+tt6jRl1KkhP7sT9Wk/M54duxJRRG/4Js2DZ5eRHap8VnXwc9Sn/cw6hi8NRtBDf0f5zg9hUNWzjhXHDkLE3HVOr8LmKrKzs/HRRx85ZG4ej4fY2FgkJCRg5MiRiI6Odsg6BALBPXBvcaaNKN74IlQ3TrMOE/hFw6Csg0HdyDpO0nkYwub8GxSHa7Ud8nN/oCbl6w5Vz3I2wtB4BE543aqddMOZ31C59xPWMR6BnRE+dy14XoFoLj6H4g3Pg9ZrWe8JnPAmZIOfsNiOuxlHivOd9OzZE4899hgSEhKcsh6BQHAubi3OdWk/o/rg56xjuEJvRC3cBNqgR8kvi832b5b2mYbgqR9avJtrLspG5b6V0FRcsdhud8Gr+xgETHgTfGkw6zjl9VMo/WUJa2S2OKo/wuasBkfo1fZaY04yyre/Bza3PsUTIGrhL/AI6GS1/XcbzhTnVoYPH45FixbB09P9UvHuFqqrq1FW1t4TFhQUhOBg9r8dAsFRuK046+pLULjuURh1auZBFAfhT3wJSaehAACDqh6lW15Dc/F51rn9hi+A/+iXWMcYdc2oObwG9ZnbrOp7bAquSAqBXxT4vhHgy8LBk8hA8Txuqwpm1ChhUDfBoKyDrr4E2rpi6Gpvsr9/C+B4SBA4/nVI+z5s8oFEU5WPou+fgVGjZJzDq8c4hDzyMSiuoN21mmPrUHt8PasNHsFdEbXgZ5dXZ3M0rhBnAAgMDMQHH3yAyMhIp699L/DHH3/gu+++a/f6rFmzMHfuXBdYRCC4a54zTaPij3+aFSb/0S+1CTPQUn0r4qn1KN/1AZpyDzDeV3viO/C8A+GT+KjJ680lF1C+/V2zu3AmeJ7+kHQZDnFUfwjDe0HgG9GheWijAZrKq1CXXIDyxmmorqfDqGu2ag6jRomK3cvQlHcIwQ9/DJ7n/wK09IpalP6yhFWYZYMeQ+CENwHKdDE5/5EvQF2ax9oXWlNxBbXHvoH/mMVW2X6vwOVy0bNnT4vGGo1GNDc3Q6FQQC6Xo7nZ/M+7qqoK77zzDpYvX46oKNINjEC4F3BLcW7I3g5VYSbrGM9uD8Av6Zl2r1M8AUIf+RQ1vpGo/fM/jPdXJq8A768+0LetnbkVVQc+s6oyFtDyYODd6yF493oQwuBudgmCojhcCEO6QxjSHT4DZoPWa6EqyID8/B4orqSYPe+9FeWNdNxc/xhCH10JUUQfGHVqlG5+BTo5Uy4zhYCxi+Fr4nt8+zAKwdP+gcJvZsGgrGMcVpf2M7z7TIHAL9pim+8VJBIJli1bZvV9NE2jvLwc+fn5SE1NxZkzZ2AwmD56aGpqwj//+U+sXr0a3t7etppMIBBcDPcjV/jhWNAralG65VXQBmbh4YpliHhiLTgCsekBFAVxzADwZWFQ5qcyuKVpKK4cgzg6EXxpCGiDFhW7PmzptWyFG1sYGo/AiX9D8NQP4Nl5GHheAQ6LTqY4XAj8IuHVYyx8Bs4GVyyDtqaAded7K0atCo3n94Ij8kZD+kaoCkwH2lEcHkKm/xM+A2ZZNC9HIIbAP5rVWwHaCF1dCbx7PWjRnHcj5eXlOHbsWLvXPTw88Mgjj1g9H0VR8PLyQnR0NEaMGIEJEyagoaEBhYWFJserVCpUV1cjKSnJ6rXuZ65cuYLs7Ox2r8fHx6NXL1KOluAa3K7xRe3xb2DUKFjHBD34NrgSX7NzSXtPQfjcrxmLdNB6LUo3v4rmorMo/nkRGi/stdhOUXgvRDy9HlHPbYRXj3GgOM51QnCF3vAd+hRil+xG8NQPwfMOsug+2qhH1b5/oemS6SYiHIEYYY+vgXevh6yyx7PLSPgkzmQdo7x2Eoorx62al/A/ZDIZXn/9dbz11lvgck1nHJw4cQKXL5POYATC3Y5bibO2thDy7B2sY7x6jIVX/HiL5xRHJ7JWCDOoG1H0w7Novtn+ydkUfJ9QhD66CpHP/ghx9ACL7XAUFJcPad/piF28C/6jX7Ypj5sn8UPEvO8g6TSkQ/cHjH/dbCW2qgP/x+oVIZhn2LBheO211xiv79jB/jdEIBDcH7c6c64+/CVrOg9X7IOgB9+xel6BXzSiFvz8VyT3uY4ZR3EgGzgH/mNsE0BHQfE84Dd8Prx7TkDFno/N5obficA3AuFzv7apzCmHL0TghDdRuuVVxjG6+hI0ZGztUL9owv8YMWIEUlNTkZ6e3u5aZmYmFAqF3dKrGhsbUVxcjIaGhrYANZFIBB8fH0RGRsLLy8vMDNajVquh17evCMj2nmiaRk1NDcrKyqBQKKBQKDBhwoTbxigU7b1yWq3ph0WtVmty/K1QFAWJxHwvdo1GA52ufRyLRCIBxXAMZjAYUF5ejrKyMqhUKmg0GohEInh6eiIiIgIBAQFm12XDYDCgoqICpaWlaG5uhlqthqenJ7y9vSGTyRAWFsZomyPQ6XSoqKhAU1NT288PQFvFvMDAQAQGBtp9XZVKBaPx9qNMDocDsZjh2BQtgZsVFRUoLy+HUqlEc3MzxGIxvLy8IJPJEB4ezujdshS3Eefm4vNQXD7KOsZ/1CKL3Nmm4Ip9EPH0t6jY+SEac/dbdS/PKxChMz6FKMrG8phOgC8LR8TcdajP3Irqg6st2qVyhF6IePYHu5Ta9Ow6EpK4oVBeO8U4pu7UBvgMmA2K1z41i2A5c+fONSnOer0eOTk5GDKkYx4Qo9GIrKwspKenIysrC3V1zIF+AODn54f+/ftj8ODB6N+/v10+0FevXo20tLR2r//++++3lTGlaRpnz55FSkoKzp8/j4aG25vNjB8/vs0evV6Pxx9/3GIbdu7ciZ07d7KOEQqF2LZtm9m51q9fj0OHDrV7/aeffoJM9r+ywjqdDunp6Th+/DhycnJYo/X9/PyQmJiICRMmIC4uzqwNQMtDz4kTJ5CWlobc3Fyo1cwZMVKptK0i3cCBA+0u1FqtFllZWbh48SKuXLmCa9eumXwguxWZTIZu3bph2LBhGDp0qM0CCACLFi1Cff3t1Q47deqE1atXt7P31KlTSE1NRW5uLlQqFeOcYrEY8fHxGDJkCEaNGgUez3qpdRtxrkn5mvW6wC8a0v7WB9XcCsUVIOSR5eD5hLQEflmAJHYwQmYst1tdbqdAUZANnANReC+U/foWdA2lrMON6ibUp29CwJgldlk+cMLfUHjjUcZa6HpFDRqyt0M2cI5d1rtfiYyMRGhoqMkCGvn5+VaLs8FgwMGDB7Fjxw5UVFjekay2thYHDx7EwYMHERoaikceeQRjx44Fh+PYU7Pz58/jP//5D4qKihy6jrNISUnBxo0bUV1tWRXC2tpaHDhwAAcOHEBiYiIWLlzIWDRFq9Vi586d2LFjB5RKywJI5XI5UlNTkZqaipiYGDz99NPo18/2DUpJSQl27tyJEydOWJQqeCv19fVIS0tDWloafH19MXPmTDz00EMO3eEbjUbs3bsXv/76a7uHPyZUKhUyMzORmZmJzZs3Y9asWbc9KFqCW4izpuIKVAUZrGMCxi6xT9AVRUHfWGXRUJ/+MxH44NvWl/t0E4ShPRD13EaUbn4FzSUXWMfWpf4AgW8kpH2n27yuwD8askGPoY6lTnfdyZ/g03/GPV+YxNHEx8ebFGdrxBVoEfO1a9eioKDAJnvKysqwdu1aHDhwAIsXL3ZIDXCaprFhwwZs374dblpDySrUajX+/e9/49QpZm+TOc6cOYPc3Fy88cYbGDRo0G3Xrl27hpUrV1r9O3ErBQUF+Mc//oE5c+Zgzpw5HRJDuVyODRs24PDhw3b5udXV1WH9+vU4c+YMXnvtNUil9uvO10pNTQ1WrlxpU5BldXU1vvrqK1y4cAGLFy+GUCi06D63CAirS9/Iel0U2Q+e3R6wy1r1GVssisr2H/0Sgia/e9cKcytcsQ/Cn1wHcXSi2bGVyZ9CXX7JLuv6jlgAjoD5LE7fWIHG83vsstb9jK+v6WOepqYmi+c4fPgwli5darMw30p+fj7eeOMNk6lltvLdd9/h999/vyeEWaPR4MMPP7RJmFtRq9X49NNPbzvqyMjIwNKlS20S5lZomsbmzZvxxRdfWP29z8nJwcsvv4xDhw7Z/eeWnZ2Nt99+2+JdraWUl5dj6dKldst+OHHiBN555x1Wd/ituFyc9U3V7PmxAALG2qeyVHPxebO1ugHAf9QL8Bu+wC5rugMt6VFfmo3CpvValG37GwzNcpvX5Aq9zaZW1aVtsHmd+x2mYCSmIKc7+fXXX7FmzRqzZ31Ay4NAZGQkIiMjGR8KbkWn02H16tVITk62yBZLOHLkCHbv3t2heymKQlxcXLsvf39/k+NlMpnJ8bd+depkW834tWvX4tIl9gdiLpdr8W7LaDTis88+Q2lpKXJycrBixQqTgWh3whaYdidHjx61OiOAoijI5eY/V/h8Pvz8/BATE4P4+HjExMRYtCMuLS3FqlWr7Cb8zc3NWLZsmUVHDNYEXl6/fh2ff/65RXa63K3dkLmVtRqXKDwBoog+Nq9j1KpQvv1ds5W/fJPmwW/k8zav525w+EKEPfZvlG55jTVYS9dQisrkTxE6Y4XNa8qGzEV9xmbGSmbamkI0F52FKLKvzWvdrzDtkAUC88F2hw8fxsaNzF4riqIwdOhQjBgxAgkJCe0+hBQKBXJycnDs2DGkp6eb/MChaRrffvstZDJZhwPUbuXHH380+bpQKERCQgK6desGmUwGkUjU9h5a4XK5+Pzz9g/nTLW1x40b5/Da2hcutD9ukkqlGDt2LPr27YuYmJi2aHidToeysjKcPXsWycnJjLthjUaDL774ApWVlSYfurhcLpKSkjBw4EDEx8fDx8cHXC4XNE2jtrYWeXl5OHbsGLKyshjt3rRpE4YOHWpxY5CePXti4MCByMhof3zZs2dP9OvXD7169UJcXJzJWIWqqipkZGRg7969KC01HUOTk5ODU6dO2aUIj6mjIqDlZzNmzBj06tULnTp1gre3NyiKAk3TqKurw+XLl9uCxpgEOCMjA6mpqRg+fDirDS4VZ9qoR0PWdtYxssH2+eOoPrzGbGCUz4BZCBj7il3Ws4RaLY0zDXpMCHTOuSvFFSD00VUo+mE+NBXMrpqm3ANQxI9vV9rUWnie/pD2mYaGM78yjpGf3UnE2QbujDJtxVwJz+LiYnzzzTeMHyA9evTASy+9hIgI5rrwnp6eGDJkCIYMGYKioiKsXbvWpAuQpml88cUXiIuLszn9506XoI+PDx599FFMmDDBogcSd4aiKMycOROPPvqoyZ0yn89HVFQUoqKiMGXKFPz222/45ZdfTP4MmVyxvXr1wqJFixAWFmZyfX9/f4wcORIjR45ETk4OVq5caXLHq9PpsG3bNixZYnkQ6bx585CVlQWDwQAej4fRo0djypQpFtWDDwwMxOTJkzFx4kRs3LgR27eb1o0tW7Zg6NChdg8Q4/F4eOKJJzB58mR4eHi0u05RFPz8/JCUlISkpCTMmTMH//rXvxiDFX/77TcMGzaM1U6XurVV19NhUJn+cAEAvjQEnt3H2L7OzSxWgQAASachCJq01Oa1rOGmyoADVVocrLKujrctcARihD++BjxP0668Vir3LreLe9s36WnWc/umvEMWlx8ltCc3N9fk62w7mlaxZHJ9P/TQQ/j0009ZhflOIiMjsWLFCkyaNMnkdZVKha+++sri+Syha9euWLNmDaZMmXLXCzOXy8Xf/vY3PPnkkxa5sLlcLmbPno0XXnjB4jVGjx6Nf/zjHyaF2RQJCQlYsWIF49HJiRMnLD4/BYDw8HBMnDgRMTEx+Oyzz/Dyyy9b3aiFx+Nh3rx5jOVwb968afcKeV5eXli2bBlmzJhhUphNERERgZUrVyI2Ntbk9YKCApw9e5Z1DpeKc2MO+1mUbPDjtgdk0UZUJf+LtV42z9MPwdOXMXZechQ3VC027XeyQPO8AhAycwXr+9UralF7/Fub1+L7hEHSZSTjdaOu2eq8c0ILN2/eZHRtdunShfG+tLQ0XL161eS1sWPH4vnnn+/QzoPD4WDRokUYP950Bb/s7Gzk5ORYPa8punbtiuXLl8PHx8cu87map59+GsOGDbP6vkmTJrWLzjZFjx49sHjxYqvzgsPCwvD886aP+TQajdnz8jt58skn8dlnnyEmJsaq+0zNExISYvKaqaOCjsLhcPDWW28hPj7e6nvFYjHeeustxgfHzEz25k4uE2ejrhmKy8cYr1M8D0j7TLN5HfnZXdBU5TMPoDgInbnytlaKzsBAAzmN/zsP2l+lxeFq5wm0OKo//M2crTdk/gpt7U2b1/Ixk5/eeMF+AUP3Ez//bDpVjc/ns7aoZCqaERkZiRdffNFmuxYuXIjQ0FCr1rYGLy8vLF269LZiJHcz3bt3x7RpHf+smz17Nut1LpeL119/vcMFO0aOHMnoibFWnMVicYcKctwJl8vFlClTTF5j8iZ1hGnTpqXg1yoAACAASURBVKF3794dvj80NBSjR5s+Hrx48SLrvS4TZ8XlFNbexF7dHgBHaFtZQKNWhZoUdleabNBjLqn8lS3Xo0l/+1lRcqUWf9Y6T6D9RiyAMKQ743XaqEf14S9sXkfSaQhr9bHm4nN2caHfT6SkpJgMrgGAxMRERldkUVERbty4YfLawoUL7fLBKRAIMH/+fJPXLly4YLbimDkmT57MGGF9N/Lwww/bdEYaFxfH6h4ePny4TWUvKYpiFJgrV650eF5b6dvXdKxKZWWlXebn8/mYPt32ug/jxo0z+XphYSFrERaXiXPTxcOs173iTb8ha5Bn74BeUct4ne8TCv8HbN8pWIvGSGNfpenzvl3lWpyuN5/WYhcoDoImv8fq3lZcPgZNJYvnwcJ1PHuwxA7QxpbWngSLOHHiBNasWcN4fcaMGYzXTJXEBFrc4PZsj5iYmGjyzJqmaUYbLIHH4+HBB++dtqNeXl4WuaXN0a1bN8ZrY8bYHrfDND9TQKIzCA0NNflQ09jYaJf5ExMTbyut2lFiY2NNxhHQNM2am+0ScaaNBqgKmP3tHL4IkjjbwuFpox51aezFTQLGv87cE9qBJFfq0KAzHSVLA/i1TIMrCuYGIPZEGNoDMta+zTTqTv5o8zrmOokprv5p8xr3OjU1NVi1ahVWrVoFg8H078eoUaNYz5uZ3JDm0jqshaIoxpQWWwJ2Onfu7JBKUK6ia9eudoksZqrExuVy0bVrV5vnZ9qZW1Psxt5QFGUyx7i5uZnx78Ma2I6GrIHL5TIGV7J9/1ySSqUuu8jas1nSeRgonmVRcUw05eyHvpG5Ko4ovBe8bEwV6ghXFAacrGN3XRtpYEOxBq91EsJf4PjnJ78Rz0F+7g8YtaYjL5vyDsB/9Evg+5g+R7QEcWRf8CR+0CtNezKU106BNuqd3hfbnTEajSgtLUV+fj5SU1ORnZ3drnvOrQQFBeG5555jnZOpClhCQoJNtjLNuWXLlnavM7nVLaF7d+ZjmLsRW4uYtMJUCCM0NNTiAiYdmd/SOt2WYjAY0NzcbLYbWCumHmxomoZOp7O5KUbnzp1tuv9WmDq3sb1Pl3wSqm6076RzK57dbRfNhqzfWK8HjH0FcGI7NACo1hixoVgDowVFbJoNNL67qcGrnYQQchxrJ1fiC9nAOahN/d7kddpogPzsTtuOACgOxJ0GM5ZONWoUaC4+D3FU/46v4aYolUq8//77Fo3V6XRQqVRQqVRoaGiwuNKXVCrFBx98wNq+Ua/Xm3RDcjgcq9KmLCUyMtLk65Y2djAFU4Tu3Yq5fHRLYWpvaK/5+Xw+BAJBu99HS6qPMdHU1IRTp07hypUrKCwsRFFRkcW/787AXt87gLmSH9v3z0XizNZrmII4eoBN82trC9FcfJ7xujAswelBYHIdjfU3NWg2WF5erkpjxC8lGjwTKYSjHyNkQ59C/enNjEF6jed3w3/UCzalm0k6DWGta64uvnBPirPBYMD588y/j7YSFBSEDz74wKzAMu1yxGKxQyKfb62edCtqtRoGg6FDOxt79ah2FyzpBW0JTK5xe83Ptoa1VFdX44cffkB6erpFZWNdhT1/1zrSoc3pZ860XsvaIUngH2VzWpP83B+s132HPmnT/Nai0NNYV6hGrZbZJclEbqMBx2ocH8HNFUnhlTCR8bpOXgFV4Rmb1hB3GgywPGY0l9onB/Z+gaIojBo1Cv/+978t2vkyPaU7KiWJoijGuTu6Q2oty3mv4Oh0MHdLN0tJScFLL72E1NRUtxZmAHbJXLBpfWcvqKm+zlrfWhxlvnuSOZry2jc1b4Xn6W9zWUqrbPlLmKs01gtzK/sqtejuxUWwh2OfpXwSH4U8m7mgfVPeQYhjBnZ4fp7EDwLfCGjrTJe0U5cQcbaU3r17Y86cOVYVR2A6e1Sr1fYy6zYMBoNJEaYoyi7noIS7iyNHjmDNmjX3RDcxZ+B8ca5gz4uz1d2srSmErr6E8bp3wiSntYGs19FYV6BGTQd2zLeip4FfSjR4JVYErgP928KQ7vAI7sZYd1uRn4ogmrbprF4YnsAoznpFDXTyCvCllhXTv58QCASIjY1FQkICRo0a1aEzYrFYbNLN3BqAY2+XcU1NjcnXremARLg3KCkpwVdffcUozJ06dcLAgQMRHR2NgIAAeHh4WLTrf/PNN+2WOuVuOF+cK02XDWxFGGxb2L8i/wTrde/ek22a31LqtDS+LmxGndY+T4klzUYcr9FhdIBj3VRe3UczirO+sRKayqvwsOFnJAzryX7uXJp7z4kzn8/HwIGWeRx4PB4kEknbl7e3N6KjoxETE2Nz9CmHw0FoaKjJrj4FBQV2j9hmigwPDw+36zoE9+f777836cb28fHBq6++in79OrYp68hZ7t2CC3bOzOJMcQXg+1lXCP1OVNeZCxzwpSHwCGLOAbUXFRojvilQo1FvX/fN/iotenpzEehA97Zn11GoSfma8bryeppt4hzCXCwBALQ1pj/Q72ZEIhGWLnVuUxUmYmNjTYpzVlaW3cWZqeWgrXWVCXcXcrkc2dnZ7V7n8/lYtmyZ1c0v7hec/tjBVm1K4B9tm8uZpqEuzWO8LOlsfWF5a6nWGvG1A4QZaHFv765wbKqBR1Bn8H2Yu9aoS22rWyvwZ/9g1tWzt/Uk2AZTneCUlBS7prGo1WqcOmW6b3ifPrb3ZyfcPZw9e9Zkfv6wYcOIMLPgVHE2qptgUDOfD3gExtk0v7auiHV+caztZfLYaNTT+LZQDYUDhLmVvCYDrikdWz1MFMXcX1ldxvzwYwlckRRcMXMnIbZ4AYLtDBo0yKR7vL6+HocOMQdSWktycrLJ6kdCobDDLkxHwXT+zVbwhWA5TLEH9igoY49KYO6KU8VZ38RefIDva9tZlLqMvcuHMLSHTfOzoaeB/xSq7XbGzMbeSi0cuYowlDkCWCevYKzyZSlsu2ct2Tk7FKlUisGDB5u89vPPP9tUIKSViooKk5XBAOCBBx6wuCeus2Cyh60pAcFymKpg2fp7kJWV5dLyoY7GrcSZ5xlg0/xs55VcsQx8qeOqCyVXalGqds6T9k2VEbmNjntiFIWxp+doawptmp8vY3ab65uqQBvcp0rQvcjs2bNN7hZVKhU+/vhjqFSmy7haglKpxMcff2wyPYvL5bI25XAVTFXViopMZxUQrIOp0hZTL3JL0Gq1+P570xUN7xXcS5y9bBNnXUMZ4zWBr/3LE7ZyTWnAcScUCrkVR7aW9AjuyloJjO37bAlsZ9qgjajav4q1nSjTfVbfc58SHR2NCRMmmLxWUFCAd955p0M76KqqKrz99tuMovbwww/b1LrQUQQFBZl8/eLFi6ittc1LRAACAkx/rv/5558dKkRiNBqxZs0aFBcX22qaW3OPiXM589zejvtQ2FPhWDezKa4rDShz0E6d4gpYq7R1JGjLqFVC11AKdWkuY4ONVhrO/IbSLa+xT0gboSrMRNWBz1Cw9mFc/Xgg8pcPRf7yoSj5ZQmai89ZbeP9xDPPPMMolAUFBVi8eDH27NljUe1krVaLPXv2YMmSJbh586bJMVFRUXjsscdsstlRREdHmyxzaTAY8PXXX7Oea+p0Opt2gPcD/fr1M1ltq7S0FN99951VRUmampqwfPly/Pnnvd/FzmmpVPJzf0B+lrn6FADwPH1tWoOtCxXP0zHN2S82GVDU7JrAkawGPUKDBQ6Zm+cdxPgwpasrhr6xEgZVA/SqehhUDe2/lHUwNLf+v9xqV7XqxmmoS3JQdfAzBE54A8KwBOjkFVCX5UF1PR2Kq8dN2mfUNUOZfwKq66cQPH0ZvBMmdej93+uIRCK8//77ePvtt03W3FapVFi/fj22bduGpKQk9OrVC5GRkW0uSrlcjuLiYly4cAEnT55k7Usrk8nw3nvvuV0pyVY4HA4GDRqEo0ePtruWmZmJ9957D3PnzkX37t3b8mrlcjkyMjKwfft2BAUF4aOPPnKy1XcPEokEQ4YMwYkT7WtQJCcno7KyEvPmzWON3G5qasLRo0fx+++/s/6u3UtYJM56RS3q0zdBeT0NBkUNKC4ffN8ISOKGwrPLSAj8o1nvrzm6FrUn/mt2HXXZJfCaasDxkLR8CVr+tRRDs5zxGsfDMQXz08y0f3QkuY0GTHFQvQ6+dxBj2lRjTjIac5Ids/AtNJflQddQhvr0XyAMi0fVgc8svpc2GlCZ/Ck8Ow8DR8jcqel+JioqCu+//z4+/vhjxqCdhoYG7N27F3v3MheOYcPHxwcffvgho+vYXZgxYwZSUlJM7uLy8vLwzjvvQCAQwMfHB2q1+raqVGVlZSguLnZIZ697hWeffRZZWVkm4xmysrKQlZWFqKgodO3ata1CmE6nQ11dHQoLC3H58mWTHoyAgAC7BDG6I2bFWVNxGcUbX4JBWXfb6zp5OVQFGag+9G94BHWBV/cxkMQNgUdwN1BcPnT1Jag59g38H3gRdWkbLTKmdOvrJl/nCr3B8RCD4+F5m2hzRd7gCFpfF8OoYXaXUnz71/LVGoGrDk5rYqNaa0SVxuiQoiQckesb2usaysCXBkPXVAWJ2PocdaO6Ccob6fDqMc4B1t0b9OjRAytXrsTHH3+MsjLbYgnupFX83fGc+U4iIiIwa9YsbN26lXGMVqtFVVVVu9dpmsaePXuwaNEiR5p4V+Pn54e33noLy5cvZ8ynv3nzJuOxiCmmTp0KrVaL/fv328tMt4JdnGka5Ts+aCfMd6KpvApN5VXUHFsHisOD38iF0DdVQ3H5GLzjx4PWa2wy0qBuZM1ftgSOwP7dbG6oDNC5OBWyqNkx4ky5QVk8Wq8BJRDD2NzY4Ycro9qypu33M+Hh4VizZg02b96MHTt22Jzfy+VyMX36dDz22GMQCBxz7OIIHn/8cVRWVuLYsWNW35uSkoJ58+bdc12z7Em/fv3w/vvv47PPPrPJNU1RFGbNmoXHH38c69ats6OF7gWrOKvLL0FTxVzRyxS0UQ9QHOgaSsGXhblN3irFtf95V4WTUqfYcFRQGCjnNAdhgyv0grG5EVyJLwyKjkXNCvxJBSJLEAgEePrppzF27Fhs374dx44dsygY7M45HnjgATzyyCMICXFc2qKjoCgKr7/+Orp06YJNmzYx9r++E5lMhoULFxJhtoDevXvjq6++wk8//YRjx45ZXZWuW7dueOaZZ+xSwMTdYRVncztmJjgeEhjVCnAEIrORuU6DJTWoo9jabcoeVNvQipINnsQXXLEPDCrXBV8I/KJRn7kN0si+oLj8lt8rjWUfmADgEdgZogjnlYoUi8WIi2tf5c6eDe8dTVhYGBYvXoz58+cjMzMTWVlZKCgoQElJSbszPy6Xi/DwcMTExCAxMRGJiYkQi8V2sSM4ONjk99Je87MxefJkjB49GocOHcLZs2dx6dKldgVJZDIZunXrhiFDhiApKclssFtgYKDJ92OvTmASicTk/PY864+NjbX6gc0UXl5eePnll/H000/j2LFjyMnJwdWrV1FX115vxGIxIiMj0bNnTwwbNgyxsbG3XQ8ICDD5vq3pehYdHQ0/v/bZKfZsqhEUFGT1ZwNFs8Sxa6qvo/DrmVYb4jfiOWgqr0LXUA5pv4dRte9fVs9hb4KnfABpv4ftOudPRRqcb3Rtw/A4CRcvxjiuNy5tNMCgqodBWQ+9oqYlCltVD72iDgZlLfTK+pb/b6qBQVUHWm+fAiIUh4foF39Fw5nf4TfsGXAlvgBthKYyH6qis2jKO4TmorMAQxIb3ycM4U9+DYFvpF3sud8xGAxQKVtAT1isRgSicTmTll3CyqVCo2NjeBwOPDy8iK7ZAeg1WqhVCqh0bQcg0okEsYCMfcDrDtnj4BOEIb2MFsW806MGiX4PmFQFWY5tPiHKSgODzzvQPC8g8H3CQHfOwg8aTDEsZa17LNuMftPaS1ao2MzrCkOFzxPf/A8/eER1NnseKNW9ZeI/yXaitoWQVfWtQi5oqYl/eqv60z4jXoeAr9oBE5441Zj4BHcFR7BXSEbOAf6xgoorvwJVUEGdI2VMDbLwZOGQBKXBJ/EmeAIHL/Lul/gcrnw9vZmrPZ0ryMWi52ya7+fEQgEd1WMgqMxG60d8vAnKN6wkLWACFfiC6/uYyCK6gdxZB/wvIOhk1dAJ68A3zcCHIHYbu5tnqcfeN7B4HkHgS8NBl8aDJ40uEWMpcEtxTMc4MI2hTvsGQQcN3hCuAWOQNyyW7Vgx3rbrlzZKuL14HkHWhRhzfMOhs+AWfAZMMsephMIBILbwOrWbsXQLEdd6g9QXDkGXX0JKIEYfGkwRJF94dl1FMQxA0BxmHW+9vh61BwzH1XHEUjaxJYvbRXgEPCkQX+JbxAorvs8We2t1OJItevynAFgoIyHOWHu1UiAQCAQCLZhkTjbDE2jPmMLGs/vBiUQgS8N+Ut8WwSXJ21xP99txSJO1+uxtdS2NDFbeTBIgLEB7ll5iUAgEAgdwznifI9SrjZi1TXXNlt4pZMIUSLX5yQTCAQCwX6QT3UbCBFy4Ctw3ZmvhEshQkh+hAQCgXCvQT7ZbSTBy2m9Q9oxQMaDm8WDEQgEAsEOEHG2keF+fJcIJJdqWZtAsDcNDQ348ccfsX37drsUnSAQCNbjum3fPYKvgEJfKQ9ZDc4tRjJExoeMT7bN7oRKpbK4eYRIJIKvr69bFrP48ssvkZmZCaClqcOMGTNcbJHj0Wq1yM/PR21tLYxGI/z8/NC5c2cIhY4r8GMOuVze1nEpKirKbVtuEhwDEWc7MCVYgMtNBigNzomt8+ZRmBRE/lDdjcuXL1vd1zcwMBC9e/dGUlIS+vbta1XZQUfRWqEJwD2/c9br9di6dSt2797drp2hWCzGtGnTMGvWLJdUQlu7di1Onz4NAHjxxRcxceJEp9tAcB13RbS23miASq+GzqCDWq8Bn8uHkOcBEc8DfJb8amdyVq7Hz8WOT6viUMDCKCG6eLpDCZQWmvUa6Ix6KLQq0LQREr64pcyhQAzKHcqoOYns7Ow2cRaLxay1eVUqVbvuT5GRkViwYAH69HFePXBTlJaWYtOmTZBKpXjqqafccndvD2iaxrJly3DmzBlwOBwMHz4csbGx4HK5uHHjBo4fPw6DwYAJEybgpZdecqptpaWlePHFF9v6S4eGhmLdunVu8fBGcA5uoWw6ox4FDSW4Vl+Ea/VFqFDUoFJZi0plDWqa66E3svdM9hP5IEjij2CJH4I9/RHhHYKuvtHo7BsNEc85BTr6Snmo1BhxsMqxO43pIQKnC3OdWo4rtQW4WleIMkU1KpU1KFfUoEJRDaWOPZXMgytAsKc/gsR+CJD4ItwrGJ1kEejqG41Qr8B7VrxXrFiB6OhoxutGoxFVVVXIy8tDamoqsrOzUVRUhA8++ACTJ0/G/PnzXVa3OiwsDG+99ZZL1nYmKSkpOHPmDPh8PpYvX46uXbvedn3ixIl45513cPDgQUydOhUREc4rRbxz507QNI2oqCiUlJSgrKwM6enpGDJkiNNsILgWl4izSteM7IpLOFORi6zyPOTX3zQrwGzUNjegtrkBF2uu3fY6h+IgWhqKHv5xGBzWG4NCe0EmdFxt4ImBAuiMQEqN/QWaAjA5WIBhvo53Z9+UlyGt9BwyynNwubYAVcqOtWsEAI1Bi5vyMtyUtz+LFfNF6BnQGYkh8UgMjke8fxy4HPfxCDgSDoeD4OBgBAcHY8yYMbhx4wbWrVuHK1euYM+ePZDL5XjzzTfJTsmBpKamAgDGjx/fTpiBlvaE/fv3R0ZGBnJzc50mznK5HCkpKQBaekynpaXh2LFj+P3334k430e4RJyXHFqOc5WXHb6OkTbiRkMJbjSUYM+1Y+BQFLr6xiApoh8mxAxDjE+Y3decEixAiJCD38o0sFdHSR4FPB7ugT5Sx/y4jDSNrIo8HCo4hbTScyhXMNdRtycqXTMyyi4go+wCAGBhn0exsO/9WSc7NjYWK1aswNq1a3HkyBGcOHEC4eHheOyxx1xt2j1La4vCqCjmnt8+Pj4AALVa7RSbAGD37t3QarUICgrCoEGDEBISguPHj+Pq1au4dOnSfdHLmOAice4X3MMp4nwnRprGpdobuFR7A9+d+w3d/WIxqdMITIwdBl+R1G7rJPrwECHiYFe5FpcVHfcIAEAnCRczQwUI8rB/1lt+3U0kX/8TB26kokrVsd7d9qR/SLyrTXApXC4XixcvRmNjIzIzM7Ft2zYMHTqUVTxaoWkaxcXFuHz5Murr66FWqyEQCBAUFISePXsiMDDQYjsqKytx7tw5AMDYsWNZ3evZ2dmorq5GVFQUunXr1vb69evXce3aNdTV1WHq1KltfWsrKipw/vx5AMDIkSOtjoY+duwYNBoNunfvjshI29qBtgpva0T0nRgMBuTl5QGA03bNGo0G+/btAwBMnToVHA4H0dHR6NmzJ3JycrB9+3a8++67Nq2hUqlw7tw51NTUoKGhAWKxGAEBAejTpw+k0v99Dt64cQP5+fnw9vY2u2NPSUmBVqtF7969ERwcDKDl6CYnJwfFxcXQaDQWRf1rtVrk5eWhoqICdXV14PF4CAwMRFRUVLtezvc6LhHnxJCe+P78dlcsfRutQv3lmY0YFzMUTyVMQ5zMPv1/gzw4WBgtxFWFAcdrdbiiMMCa7o6RIg5G+PPRV8qz66ksDRqZZTnYfDEZJ4qz7DizbQi4fCQEdHG1GS6Hw+FgyZIleP7556FSqbBlyxYsXbqUcXxTUxOSk5Oxf/9+1NaaPn6gKAoDBgzACy+8AH9/f7M23LhxA1999RWAFgFlE+fk5GRkZGRg6tSp6NatGy5cuID169ejqKiobcyYMWPaxFkikeC///0v1Go19Ho9HnroIbP2tJKfn4/PP/8cHA4H3377rcX3MdGnTx9kZ2cjJSUFjz76aLsHhQ0bNqC0tBSxsbHo16+fzetZwsGDB9HU1ASJRIJx4/7XmW3atGnIyclBRkYGiouLO/SwUFZWhi1btuDUqVPQatv3XedyuUhMTMSCBQsQFBSE7OxsbNiwAXFxcWbF+fvvv287igkODsb+/fuxZcuWNu+ETCZjFWeVSoVt27Zh3759aG42HccSERGBOXPmYPjw4Va867sXl4hz78Cu8OAKoDG0/wVxBTqjHsnX/8S+6ycwKKwXnu31CPoF97DL3F08uejiyUWjnsZ5uR43m424qTKiQWfErZlXEi6FUCEHsRIuuntxEWnnetkGowF7rh3HhtxdJs9/XU3foO4QcEl6GABIpVJMnjwZ27ZtQ3p6Opqamkw2nc/Ly8PKlStRX9/SF9vLyws9e/aEv78/BAIBmpqakJubi7KyMmRkZODKlStYtWpV287G3hw+fBhr166F0WgEn89HVFQUJBLJbT16vby8MHr0aCQnJ2Pnzp2YNGkSa1T7rezYsQMAkJSUhKCgIJvtHTt2LHbs2IGamhp88803ePXVVwG0uLDXrVuHlJQUeHl5YfHixRbbaAtGoxG7d+8G0BKMduvDwoABAxAREYHi4mLs2rULL7/8slVzHz9+HF9++WWbKPv5+SE+Ph6+vr7Q6/WoqqrC+fPncfr0aVy4cAFvvPGGmRmZWbduXdvuXyKRIDIyEn5+fozjCwsLsWzZsjYPhlQqRa9eveDn5wetVouysrK2HfiqVauQnp6OV1555Z7v/ewScfbgCjAorBf+LDrjiuUZoUEjvfQ80kvPY2BoL7w64El08Y22y9zePArD/fi49ZlPY6ShpwERh3JolbGMsgtYnbEB+fU3HbeIjYyMHOBqE9yKkSNHYtu2bTAYDDh37pzJ3YJAIEBDQwM6deqE2bNnY9CgQe0CyGiaxp9//okvv/wScrkcX375JT755BO721tWVoYDBw5AIBDgySefxPjx4+HhYTpTYurUqdi3bx8qKyuRmZmJQYMGmZ2/qqoKaWlpAFp2kfbA09MTS5YswbJly3D06FEEBQWhc+fO+Oabb1BVVYWAgAB8+OGHNrvPLeXkyZOoqKgAl8tt51GgKAqTJ09ue2h44oknIJPJLJo3LS0Nn3/+OWiahp+fHxYtWoTExMR2DxwqlQp79uzB5s2bsWrVKiQmJlr9HtLS0nDy5EkEBgZi/vz5GDhwIKvnpby8HO+99x4aGxshEonw3HPPYdSoUeDxbpemuro6bNy4EYcPH8aJEyeg1+vx9ttv39MBky5LpRodNYhVnMV8EfoGdYevyBsyoTc8BRJwKQ74HD50Rh2UumZoDTqodM2obZajpKkSJY0VdtuNZ5RdwNw/lmJy3CgsTnzCIVHeHhwKjkz0ulR7A6vSv8eFqit2nVfq4YVw7yCEewVDwhfCS+AJD54AQq4APA4XOqMeWoMeTVol6tVyVCnrkFWRxzgfBYqI8x1ERETAy8sLTU1NKCgoMCnOnTt3xnvvvYd+/foxfgBSFIWRI0dCoVDg22+/RU5ODgoLC1nTvDrCmTNnIBAI8PHHH5uMfL6V0NBQDBw4EKdPn8auXbssEuc9e/bAYDCgR48e6NLFfscf/fv3x4IFC7B+/Xps3rwZQMv3bPz48Xj22WchFovttpY5du3aBQAYPny4yeOHMWPGYNOmTWhsbMTevXsxd+5cs3M2NjZi7dq1oGka4eHh+Ne//mXSCwO05ObPmjUL3bt3x4cffoiTJ09a/R5ahXnVqlVmHx5omsbq1avR2NgIiUSClStXMrrrfX19sWTJEoSGhmLDhg1IS0vDwYMHMWHCBKttvFtwmTiPiEgEj8NlSaGi8cnIV+ApsO6Po1pVj0J5KS5UXcH5qiu4UHUFCq3K/I0mMNJG/JF/FMeLMvHGoHl4sNOIDs3jbNR6Db49uw2/XNwLgw0pagAQJPFDn6Du6B3YFT0D4hDhHQIvgcSqOdJLz7OKc3f/TgiSMLu97leCgoLQ1NTUdm5nigED+5BGwwAAHDNJREFULHuoGTduHH744QdotVrk5ubaXZwBYNasWWaFuZXp06fj9OnTyM3NRX5+Pjp37sw4trm5GYcOHQJgv11zKzqdDnK5HBRFtRX8mDhxIhYtWmTXdcxx4cIFXL16FQAwZcoUk2MEAgEmTZqErVu3Ijk5GTNnzjQbUPfHH3+gqakJXC4Xb7/9NqMw30pCQgKeeuopfP/999a/EQCLFy+2aFefkZGBy5dbAoNffPFFi87RZ8yYgdzcXGRnZ2Pz5s0YM2ZMu132vYLLGl94e3hiYEgC43WVTo3k639aPW+AWIYBIT0xv/cMrBn3dxx9/EdsmroSz/WZiVif8A7ZKtc04YM/v8Tig584Lc2oo5wpz8WcnW/g59w/OiTMHIqDxJCeWDpkAfbMWoe9s77BJyNfwazuE9HDP85qYQaAXy8fYL0+Nprkbpqi1S1sjzQegUCA0NBQAEBNTY3N890Jh8PBpEmTLB4fHx/ftgNuPWdl4vDhw1AqlW2pRfbi6tWreO2117B161aIRKK2uffv34+jR4/abR1L2L69JUA2ISGB9UFl8uTJEAgEUCgUbQ8sbJw4cQJAy0OcNe75SZMmtQXxWUNERAR69+5t0djW73FISAiGDRtm0T0URWHmzJkAWlzdrVkF9yIu7Uo1ufMDrNd/u3zQ5jU4FIWufjF4vu9sbHt4NbY9vBoL+85CoNjX6rnSSs/hiV1/w/GiTJvtsjdG2ohvzm7Fiwf+iZKmSqvv7+HfCX8fuhAH5vwH30z8EI92m4BgifnIXnNUKGtYo8K5HC4eirs7PBLOpjVq1V6u1dYynEzRsLYQHR1t0a7sVqZOnQqgRUCYHhhomm4T72nTptktMOv06dN45513UFRUhEGDBmHt2rV49913MWXKFNA0jTVr1rQJ252kpaUxpl91hJs3b+Ls2bMAzHsGpFIpRoxo+XvZtWsXDAbmB3CFQoHy8nIAlntYWvHw8LBYZG+lRw/LA2lzc3MBtAT4WXN2HB8f35YGd/HiResMvItwqT9gVOQAeHt4olGjMHn9RkMxsisu2i1yGgBifcKxsM+jeLbXIzh68zS2XtyH81WW51w3apV488gqPBb/EBYnPuEWtb2rVfV49/i/kV1h3S8qn8PD6OjBmNNjksPSmLZfOQQjzVyNJSm8L/xEPg5Z+26Gpum2D1Zz6U+NjY04efIkrly5gpqamnYNHFopKSmxu52tsEXjMpGUlISffvoJ1dXVSE5OxlNPPdVuTHp6OioqKuDp6YmxY8faw1SkpaVh5cqVMBgMeOKJJzB79uy2awsWLIBer8e+ffvw+eefg8fj3ZZGpFarsWrVKhiNRmzatKlDu8s72bFjB2iaRlhYmEUiOm3aNBw5cgRVVVU4deoUY2pRQ0ND239bk+duyz2WpOoBLcFnTU1NAFp2ztZAURSCgoLQ0NCAykrrNyJ3Cy5VFgGXj4mxw7Dt0n7GMT/l7LKrOLfC43AxPmYoxscMRW51Pr7K+gWZ5bkW3UuDxi95e5BXfQ2fjXkLPkLrdgz2JKf6Kt44vBJ1arnF9/A4XEzrMgYLes9EgNiyiM+OoNQ1m/V+TDXjPblfuX79etsOt1OnTozjjhw5gm+//fY21zePxzN5FunIDlMdSWvhcrmYPHkyfvjhB+zfvx+zZs1qZ3drkNSdqUUdpbGxEWvWrIHBYMCsWbNuE2ag5YP/hRdegF6vx6FDh7Bq1Sr8/e9/b4tczsvLg16vR7du3ewizLW1tfjzz5bju2HDhlkkNh4eHujcuTOuXr2K7du3M4rzrUGCHfnZd+Qepgh9trk74hlq/d6byte+V3D5tm9290n47fIBGBmaY50syUZe9TXEB8Q5zIaeAZ2xbuKHyCi7gDVnNuFy7Q2L7jtfdRlP73kHa8b9HVHSUIfZx8Sxogy8d3wN1HrLu2ENj+iP1wY+jUhv655WO8KWi8mMXhEACPEMwPDw/g63427k8OHDANjdi5mZmVizZg1omkZiYiKmTp2KmJiY26o83crSpUtx6dIlh9jb0ZSWCRMmYOvWrVAoFEhJSbnt3PratWu4ePEiuFwuHnzwQbvYefToUSiVSvj6+mLWLNOlYimKwssvvwy9Xo+UlBSsWLEC7733Hvr06dN2Ttq/v31+b//44w/o9S294Ldu3YqtW7dadf/169dx4cIF9OrVq901mUwGDocDo9GIiooKq23ryD2WIhKJ2oLwWvP0raE1SNLT09PeprkNLj1zBoAoaSiGhPVlHfOf8786xZaBob2wYcoK/H3oQkj4lrXJK22qxPzk9+yermSOX/L24q2j/2exMEdLw/Dfh5Zh9di3nSLMSl0zNuXtYR3zWI8H75tGF9ZQXl7eJs5sJS43b94MmqYxdOhQfPDBB+3KL94NiMXitkpYu3btwq0dbHfu3AmAObWoI7Q+nHTt2pV1t09RFF555RUMGzYMWq0Wn3zyCVJSUnDq1CnweDyMHj3aZltUKhUOHGgJlvTx8WlrhGLpV+vvRWsw2Z0IhcK2kpetu3NLkcvlbWVWHYFAIGhzZ1+/ft2qe9VqdduRjzM7hTkbl++cAeCJnpNxsiSb8XpqcTYu1lxDD3/H7Z5b4VAUHuk6Dknh/fDJyW9wqtR8NGCDugkvHViGL8b93SEu+Dv57/nfsS57i0VjuRwu5sZPwfN9Zzm1AtfWi/tYd82eAjGmdxnjNHvuFjQaDf7v//4PWq0WQqGQcXen0+naPtQeeMCyo4E7+0e7C1OmTMGePXtQVlaGM2fOYMCAAaitrW3Ls2VKLeoIre5/S3ZcHA4Hb7zxBgwGA9LS0rB69WoALZHMAQEBNtuyf/9+qFQq8Pl8fPHFFxYXFWnlyJEj+OKLL5CdnY0bN26YrD09evRoXLt2DZcvX8aZM2csLiyyZcuWth29o+jfvz/Kyspw8uRJPP/88xYfW5w8eRKa/2/vTsOaurY+gP8TEqYACsigVEQREAtyi0NxoqKIswJCoe2t17HOtYNzLdraKmr7aq3Xvj5SsaLlOqEiVKrFARUtBQ04MCrKDDImEJIw5H7Ik1ypcHJCQhJw/z7KOicbUdbZ++y9lkgkv0dPpfWZMwCM6usOV0vqoub/l/ILJFCiOLWKbDiW2O/3BcLGLYchjZ7Qjc0ifPLHTtwv75plQ5kj6TG0E3N/M1tEzvgWq0d8oNHEXCmowdEH5ylj5rr4wZjm6sTror6+Htu3b0dubi4AYNGiRR1uymlubpbPMumc83z+/Ln8vrrG2tpavulK9o5ZVnRE0dEiZclKl2ZlZbWZXdET08P69ata5P41FFnu6WlBXFx0pUlHx8fpRMzIF1VkV0XGxvbboyfn5/8CN3evXtpzVLj4+MRHx+v9HiUNX36dDCZTAiFQkRGRtK6hs/n48SJEwCku7bpNIXprnQiOQPAMs8Qyq9zy7OQ8OSWhkbzP7OdJuLIjG9gZ6q4lq+gSYg1V3YotftbGUczzuPgvWhaseP6e+LYrHAM7dPxZqKusj/1OARNHR/X4bCNMM99tgZHpNskEgmSk5OxZs0aZGRI22cGBQVRVj8yMjKSL/WmpKRQ3r++vh779+/X2ZkzAAQEBACQFuPIzMzE5cvSjYTqLjoi2zwlq1GtiEQiwfnz55Gfny//s3379im9FPt3N27cQGVlJRgMRqe/RxaLhZkzZ8rv197xLn19faxbtw5GRkbg8/lYv349oqOj222SkpOTg/DwcBw6dAgWFhZd3jvazs5Ofpzu0qVLiImJoXxg4vF42LlzJyorK6Gnp4clS5Z06fi0TSeWtQFg7BueeMvGlXLmue+vY/C2H0H7fbC6OFs44Nc5e7A16QCuF1D/IhQ0CfHpH7sQOeNbtW4Su5x/G/9O+1VhHAMMzHOfg5XD3wdTC3VnMyqycelJ++dDZT54cyZ6GWhvh7smCAQC1Nd3vKxfV1eH8vJyPHr0CLdv30ZJibQZCZvNxsKFC2l1a5o2bRqioqKQkJCA3r17w9/fX36WGZAmlvT0dERERKCkpAT9+vWTf46ucXJygqurKzIzM7Fz507w+XzaR4uU4ebmBm9vbyQlJSEyMhJFRUUICgp6pRmIWCwGl8vFyZMnkZubCyaTiUWLFiElJQUZGRkICwvDjh07Oj1zkz0YDB8+XKX3ptOmTcPp06chFAoRFxeHBQsWvBLj6OiIb775BuHh4Xjx4gWio6Nx8uRJ2NnZwcrKCiKRCOXl5fKz5jY2Nti8ebN830NXmjdvnvyc99GjR8HlcjFnzhx4eHjIV4R4PB5u3Lghb1LCYDCwcuXKHt9CUmeSMwAsfetdLEv4qsOvVzXWIoJ7BmtGfqjBUUlx2EbYPXEtwu8cRkw2dWUenqgea67swNGZO9VyzOpe2WNsTTqgcFmfxdTDV+NXYcogetV21K25tQXhdyIox9nLwBTvvzlTg6PSjo0bNyoVL2vruGDBAtjZ2dG6JjAwEHl5ebhz5w6io6MRGxsLBwcH9OnTB3w+H0VFRaioqIC+vj5Wr16NlJQUnU3OgLSkZ2Zmpvx87uzZs7ukscGnn34KFouFq1ev4vLly7hy5QpsbW1hY2MDFouFmpoaFBUVyd9rWltbY8WKFfD09ISfnx+2bduGx48fY8uWLQgPD6f985JJS0uTz8T9/f1V+l5MTEwwadIkxMfHy4+jtXfEy8nJCQcOHEB8fDwSExNRXFyMwsJCFBYWymPMzc0xceJEhISEwNDQUF7ghO7xqM5gsVjYsmULIiIikJCQAC6XCy6XCwaDAQsLC4hEojYPuaampli1alWXz+p1gU4l5xF93fCO/UjKClwnHsVhwoCR8LAe0mFMV2EyGNg0ZglM9Tn4RcE71SJ+OT5P3I2fpoap9L63gFeKtVf3oKmVenOGgZ4+dvl8jnH9NdN3tj0/p59BTvUzyphlniFK10vvqczNzTFgwAB4eHhgzJgxShdjkNVLTkxMxMWLF5Gfn49Hj/5Xw9zY2BgTJkxAcHAw+vfvr3D5W9u8vLzQt29flJaWwtTUlPZGN2Xp6enhk08+weTJk3Hx4kXcv38fpaWl8h3Ashg3NzeMHTsWfn5+YLOl/4cNDQ0RFhaGsLAwNDY2dmp3vGx3tYODA9zdOy5hTJe/v7+8D/Lvv/+OwMDAduOMjIwQFBSEoKAgFBUVoaysDDU1NTAxMYGVlRUcHR3bPAzJioR09XElNpuN5cuXw9fXFxcuXEBKSgqEQmGbpXdbW1tMmDABM2fOhJmZ+psQ6SKGhM6uCA0q5pcj+NynELd0fAD+DVMb/DrnOxizVS9K0FlHM87jQNoJhXHBQ6Zgw+jFnfoMUYsY8y5uwpOaAso4DtsIe303amSneEcevcjDwt+2UNbzdrZwwPHZu8Bk6MxWB7VqaWmhXRqTw+GofVZYX1+P8vJyNDU1wcLCAhYWFm02iwmFQjQ3N4PNZlPOhl7+PhSNU3bPjgqfKEMikWD16tUoKCjAu+++S6vrkjq0tLSgrKwMPB4Pra2t6NWrF/r06UP5/TQ0NEAgEHRq17ZsJqjo56AMgUCA1tZWtfwcZFauXInCwkIEBAS0u1z+soaGBkgkEujr66vcZ7m1tRWlpaXg8/lgsViwsrLqdkcE1UGnZs4AYGdqg3nucxDBPdNhTBG/HHtTfsEXY5dqcGRtzR/mD1GLCIcpxglImz68ZesKv4Fjlf6M7+5GKkzMbCYLeyau1WpiFrc04atbBxU22lj79oIem5gB6WxLm0URTExMKD+f7i9tZb4PdSUCALh37x4KCgrAZrNpvXNXFz09PdjZ2Sm1PM3hcDpdIawr/o2ou7VlUVGRvNzrkCGKVynVUS1NhslkKv2qoCfSyd+UC4YFKCyUcS7nD1zJT9bQiNq39K0QWmd1w5MPo0TJblaX85NxLod6QwaTwcD2dz7GqH6vVgfSpF13I/C0tpAyZraTj1YfIAjdJpFIEBUVBQDw9fXt1NEion0lJSU4deoU7d36EokER44cgUQiQa9evXr0WWJdppPJ2UBPH1vHr1C42/jrWweRp2Bm2dU2jV4C7/7UB/t54gZsu6l4Q5dMhaAaO5IPKYz7bNR8rbdbPJ31Oy7kULfXs+ZY4rNR8zUzIEKnZWRktFsW8sSJE3j69CkMDQ0RGhqqhZH1TLIOW8ePH8fatWuRnJxMeVyptrYWu3fvRmpqKgAgNDRU5WVqonN07p3zy/b9dQzHH1L3eu1nYoVjs3ZptflEY7MI8y5uQH5tMWXclrHLaM2011/9Dlef/0kZ4+88CVvGLlNqnOqWUZGNpZe2UW5WY4CBHyZvwpg3qEu0Ej1fY2MjVq5cCT6fj4kTJ8LFxQVisRh//vkn0tKkbUWXLFmi1opgrzuJRIILFy4gKipK3mzC1NRUXsDDzMwMDAYDPB4PeXl5SE9Pl8f5+flh1apV2hz+a02nkzPdDVFedh7Y57sJLC3Wac6rKcD8uM2Uta7N9Dk4HbiPskViUkEqPkvcRflZTuYDcHTWDhjoae+JtqT+BebHbUJ1I3U3rKAhftg4umcXCyDo4fP52LNnD7jcV0vi6uvrIyQkBMHBwVoYWc9XXFyM2NhYXLt2rU0Hs/ZYW1sjNDRUbS06ic7R6eQMAPm1xfhX3EYImqj/QU0dNA5fe3+slcIbMrG5V/H1rZ8oY6YMGodv31nT7tcam0UIilmD8oZXq/fIGLONcHz2Lo00r+hItbAOi+O/RAGvlDLO2cIBR2fu0GjpUEL3PXz4EGlpaSgvL4eBgQHs7Ozg4+PTqZ7QhHLEYjFyc3ORmZmJqqoq+Q51DocDGxsbuLq6YujQoWAydfKN52tF55MzAPz2JAlhST8qjHvXdSrWey3SwIg6tun6XsqNagww8MusHe028TiSHqOwPGfYuBVa7YFcLxZgacI2ZFflU8Zx2EaI0vJDBEEQRHfVLR6Ppjt6I9BlssK4U5kJOHRfuX6o6rb27QUw1e/4WIEEEhxIfbUMZ52Ij2MPqWv9jujrhllOE1QdYqcJm0X4LHGXwsTMAANbx60giZkgCKKTukVyBoD1Xoswqq/iajqHuWfwY+oJjXawepmlUW+sHvEBZUxK6QP8WZLR5s8iM86hXizo8Bp9PTY2eC0GA9pZtpfWDA/HvbLHCmOXeYZgooOXBkZFEATRM3Wb5Mxi6iF84ue0mkn88uA8wu9EoFVLK/b+zr4Ky4u+PMOvFtbhdObvlPHzhwVgYG/tHMyvEfLw0aWt+Kv0ocLY6Y7eWOjRfvlAgiAIgp5uk5wB6W7nfb6bYGGkuJTb2azLCEvar7AmdVdgMhhYM5K69GBGRQ4yKnIAAGezrkDUIu4w1tKoN+a5aafFYllDJT66FIasqqcKY4fbvoktY5dpbXZPEATRU3Sr5AwA/c1scXBKGMwMFJfAS3h6C0svbUNVY60GRtbWMGsXjLH7B2VM9ON4iFuacCaLeta8YFgADFld1xmmIxkV2fjXxU0Kz28D0p3Z301aR3ZmEwRBqEG3S84AMNjcHvsnb4Yxjb7OGRXZ+DB2Ax5X5mlgZG0tH/4e5Swy8dldRGbEUD48WBmbI8BF8+cNLz25iWUJX9F6sHE0t8dPU8MoN8IRBEEQ9HXL5AwAblZO2Oe7kVb7wQpBNT66tA1xede7fmAvcbUcRNnCsVXSigjuWcp7LPSYq9FiI+KWJuy++zO+TNpP2RlMZrC5PQ5O+RK9DLRXoY0gCKKn6bbJGQA8bYfi5+nbYW1soTBW2CzCtpv/xvpr36NOxNfA6KSCXadSfp1qV7kx2xAzHL3VPaQOPa0txPy4zTiVmUAr3t3KGYembaOseEYQBEEor1snZ0C6pHp4+td4w9SGVvzVZ3fx3oV1SCl90MUjk/Lq5wE7mmP7u2mO3rSW7lXVKpHg2INY/DN2A3Kqn9G6xtt+BP5/2lYyYyYIgugC3T45A9Ie0EdmfAsXy4G04isaqrAyYTvCkn5UWBtaVUwGAwHOnXtnHECjSYaqsqvysfi3LdifGkVrGRsAZgx+B3t81mq1tjdBEERP1i3Kd9LV0NSIDde+x93idNrXmOlzsHz4e5jrMhlMRtc8q1Q31mHqyY/QKqHXTxWQvq+Omk3dAEMVPHEDDqb9ipjsK7TPgzPAwEKPQCzzDCHHpQiCILpQj0rOgHSJNoJ7GhHpZ5QqQuJs4YBlniEKezN31pLfwnC/PJN2/HLPUCzymKv2cYhaxDibdRmRGedQI+TRvs7MwARfjV+F8f1J43WCIIiu1uOSs0xq6UN8ceMHpc84O5kPwKJ/zIWvw2i1jufYg1jsT42iHf8f/+8x2NxebZ/f1NqMi7nXcZh7Ci8ENUpd62o5COE+n3X63TlBEAShnB6bnAHghaAGm6/vVWrGKvOm1WC8N3QGJjl4gc1kqTyW53UlmBvTfqvIv+tnYoXY4IMqfyYgLb15PicRpzMTUCGoVvr60KHTsWbkh2r5OyAIgiDo6dHJGQBaWlvwc/pZRGac61QpT0uj3ghw8UWgy2RaR7aoBJxdjUJemcK44CFTsGH0YpU+63HlE5zKTMDl/Nu0N3q9rI+xOTZ4LYbPgFEqjYMgCIJQXo9PzjKFvDLsvHMYKX/rBkUXk8GAu5ULfAeOxpSBY2nV9/67sKQf8duTJIVx270/xjTH8Urfv4RfgSvPkhGfdwNPa4uUvh6Qbvqa5jgen789nxyTIgiC0JLXJjkD0oIfF3Ov44e/olQqRKLH1MMI2zcx5o23MLKvGwabDwCToXj38snMS9hz94jCuLOBP9DqviVuaQK3IgupJQ9xszANuTXPaY2/I84WDtg0ZgncrZxVug9BEAShmtcqOcvUCvnYnxqFuLwbSh1v6khvQ1OMsHXDMGtnDLYYAGdzB/Q2fHXW+fBFLubHbaa8l4m+Ma6+f/SVZC+BBKX8F8ipeYac6ue4X/YY6RXZnVqybu8zF3nMxftDZ0CPqafy/QiCIAjVvJbJWeZZXTEOc8/gSv5ttfd+tjI2h6O5PWw4lrAxtoQ1xxJmBibYeO17ys9yNLfHCs9QlDVU4oWgGhUN1Sjil+NJTQEamhrVOkYO2wihQ6fjA7dZMCNNKwiCIHTGa52cZfJrixGZEYOEp7fUMpPWdUYsA8xxnoSFwwI79e6cIAiC6FokOb/kSU0Bjj2MxR/5dyBqEWt7OGrXx9gcs5188P7Qme0uuxMEQRC6gSTndtSLBbicn4yY7CvIqnqq7eGohMlgYERfdwS6+GKC/SiwyDtlgiAInUeSswKPK/NwPicRfzy7C56oXtvDoa2/mS2mO76DOU4+sOZYans4BEEQhBJIcqapVdKK7OpnuFmQipuFaciqyqfsxaxpTAYT7lbO8LYfjlH9hsHVcpC2h0QQBEF0EknOnVTRUIVbRfdxv/wxsqvy8ayuRKObyQxZBhhsbg9Xy0EY2c8dXv2GaaT3M0EQBNH1SHJWE2GzCDnVz5FdnY/sqnw8rS3CC0E1qhprVTqLbMw2hLWxJayNLTDYYgCGWA7EEMuBcOhl12UtLgmCIAjtIslZA2qEPFQ11qKioQpVjXVoam2GsFnYpta3EcsQLCYLhix92HAsYWnUG9bGljBmG2px5ARBEIQ2kORMEARBEDqGrIsSBEEQhI4hyZkgCIIgdAxJzgRBEAShY/4Lxa/YsG/7uXYAAAAASUVORK5CYII=";
    const SPRITE = `<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="jar" viewBox="0 0 100 130">
    <rect x="22" y="4" width="56" height="16" rx="4" fill="#3F4142"/>
    <path d="M18 24h64v14c8 6 8 20 8 34v38c0 10-6 16-16 16H26c-10 0-16-6-16-16V72c0-14 0-28 8-34z" fill="#D9822B"/>
    <path d="M18 24h64v14H18z" fill="#fff" opacity=".35"/>
    <rect x="22" y="62" width="56" height="42" rx="6" fill="#fff"/>
    <path d="M50 70c-6 8-9 12-9 17a9 9 0 0018 0c0-5-3-9-9-17z" fill="#6CCBEF"/>
  </symbol>
  <symbol id="bag" viewBox="0 0 100 130">
    <path d="M14 18h72l6 100c0 6-4 10-10 10H18c-6 0-10-4-10-10z" fill="#8A5A2B"/>
    <path d="M14 18h72l1 14H13z" fill="#6E4520"/>
    <rect x="22" y="52" width="56" height="52" rx="8" fill="#fff"/>
    <path d="M50 96c-14-8-14-26 0-34 14 8 14 26 0 34z" fill="#2E9E4F"/>
  </symbol>
  <symbol id="pack" viewBox="0 0 100 130">
    <path d="M16 10h68l4 112c0 4-3 6-6 6H18c-3 0-6-2-6-6z" fill="#2E9E4F"/>
    <path d="M16 10h68v12H16z" fill="#237A3D"/>
    <rect x="24" y="48" width="52" height="54" rx="8" fill="#fff"/>
    <circle cx="50" cy="75" r="14" fill="#D9822B"/><circle cx="50" cy="75" r="6" fill="#FBE7C4"/>
  </symbol>
  <symbol id="bottle" viewBox="0 0 100 130">
    <rect x="38" y="4" width="24" height="18" rx="4" fill="#3F4142"/>
    <path d="M34 22h32v12c10 8 14 14 14 28v52c0 8-5 14-14 14H34c-9 0-14-6-14-14V62c0-14 4-20 14-28z" fill="#6CCBEF"/>
    <rect x="28" y="64" width="44" height="42" rx="6" fill="#fff"/>
    <path d="M50 72c-5 7-8 10-8 14a8 8 0 0016 0c0-4-3-7-8-14z" fill="#2E9E4F"/>
  </symbol>
</svg>`;

    const P = @json($productsJs);
    const D = { 'Honey': 'Collected by local beekeepers and bottled raw, with no heating, no added sugar and no additives.', 'Nuts & seeds': 'Carefully selected, fresh and crunchy. Packed in small batches to keep the flavour and nutrition.', 'Healthy foods': 'Wholesome pantry staples for everyday meals, with nothing artificial added.', 'Natural foods': 'Traditionally made from farm-fresh ingredients, with no preservatives.' };
    const CATS = ['Honey', 'Nuts & seeds', 'Healthy foods', 'Natural foods'];
    const $ = s => document.querySelector(s);
    const toPaisa = n => Math.round((Number(n) || 0) * 100);
    const fromPaisa = p => p / 100;
    const tk = n => '৳' + fromPaisa(toPaisa(n)).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const Q = new URLSearchParams(location.search);
    const pg = document.body.dataset.pg;
    let cart = {}; try { cart = JSON.parse(localStorage.getItem('pcart') || '{}') } catch (e) { }
    const get = id => P.find(p => p.id == id) || { id: id, n: 'Product #' + id, p: 0, s: 'jar', bg: '#FBE7C4', is_new: false };
    const cnt = () => Object.values(cart).reduce((a, b) => a + b, 0);
    const sub = () => Object.keys(cart).reduce((s, i) => s + cart[i] * (get(i)?.p || 0), 0);
    const ship = () => 0;
    let rerender = () => { };
    function commit() {
      try { localStorage.setItem('pcart', JSON.stringify(cart)) } catch (e) { }
      const cEl = $('#count');
      if (cEl) cEl.textContent = cnt();
      rerender();
    }

    document.body.insertAdjacentHTML('afterbegin', SPRITE);

    const card = x => {
      let tags = '';
      if (x.is_new) {
        tags += '<span class="tag g">NEW</span>';
      }
      if (x.discount_tag) {
        tags += `<span class="tag" style="${x.is_new ? 'left:auto;right:14px;' : ''}">${x.discount_tag}</span>`;
      } else if (!x.is_new && x.t) {
        tags += `<span class="tag ${x.g ? 'g' : ''}">${x.t}</span>`;
      }
      const fallbackImg = "{{ asset('assets/images/default.png') }}";
      const imgContent = `<img src="${x.img || fallbackImg}" alt="${x.n}" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImg}';">`;

      return `<article class="card">
    <a class="pic" href="{{ url('/product-details') }}/${x.id}" style="background:${x.bg}">
      ${tags}
      ${imgContent}
    </a>
    <div class="info">
      <small>${x.c}</small>
      <h3><a href="{{ url('/product-details') }}/${x.id}">${x.n}</a></h3>
      <div class="stars">★★★★★<em>(${20 + x.id * 13})</em></div>
      <div class="buy">
        <span class="price">${tk(x.p)}${x.o ? `<s>${tk(x.o)}</s>` : ''}</span>
        <button class="add" data-id="${x.id}">Add to cart</button>
      </div>
    </div>
  </article>`;
    };

    document.addEventListener('click', e => {
      const a = e.target.closest('.add');
      if (a && a.dataset.id) {
        const pid = a.dataset.id;
        const prod = get(pid);
        if (prod && prod.has_options) {
          window.location.href = `{{ url('/product-details') }}/${pid}`;
          return;
        }
        fetch('{{ route("cart.add") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ product_id: pid, quantity: 1 })
        }).then(r => r.json()).then(res => {
          if (res && res.has_options) {
            window.location.href = `{{ url('/product-details') }}/${pid}`;
            return;
          }
          if (res && res.success === false) {
            alert(res.message || 'Unable to add product to cart.');
            return;
          }
          cart[pid] = (cart[pid] || 0) + 1;
          commit();
          a.textContent = 'Added ✓';
          setTimeout(() => a.textContent = 'Add to cart', 900);
        }).catch(() => {
          cart[pid] = (cart[pid] || 0) + 1;
          commit();
          a.textContent = 'Added ✓';
          setTimeout(() => a.textContent = 'Add to cart', 900);
        });
        return;
      }
      const d = e.target.closest('[data-d]');
      if (d) { const i = d.dataset.id; cart[i] += +d.dataset.d; if (cart[i] < 1) delete cart[i]; commit(); return }
      const r = e.target.closest('[data-rm]');
      if (r) { delete cart[r.dataset.rm]; commit() }
    });


    if (pg === 'shop') {
      const cat = Q.get('cat'), q = (Q.get('q') || '').toLowerCase(), so = Q.get('sort') || '';
      const l = P.filter(x => (!cat || x.c === cat) && (!q || x.n.toLowerCase().includes(q)));
      if (so === 'low') l.sort((a, b) => a.p - b.p); if (so === 'high') l.sort((a, b) => b.p - a.p);
      const titleEl = $('#title');
      if (titleEl) titleEl.textContent = cat || (q ? 'Results for “' + Q.get('q') + '”' : 'All products');
      const sideEl = $('#side');
      if (sideEl) sideEl.innerHTML = '<h4>Categories</h4><a href="{{ url('/products') }}" class="' + (!cat ? 'on' : '') + '">All products<span>' + P.length + '</span></a>' + CATS.map(c => `<a href="{{ url('/products') }}?cat=${encodeURIComponent(c)}" class="${c === cat ? 'on' : ''}">${c}<span>${P.filter(x => x.c === c).length}</span></a>`).join('');
      const numEl = $('#num');
      if (numEl) numEl.textContent = l.length + ' products';
      const prodEl = $('#products');
      if (prodEl) prodEl.innerHTML = l.length ? l.map(card).join('') : '<p>No products match your search. Try another category.</p>';
      const sortEl = $('#sort');
      if (sortEl) { sortEl.value = so; sortEl.onchange = e => { Q.set('sort', e.target.value); location.search = Q.toString() }; }
    }

    if (pg === 'product') {
      const pathParts = location.pathname.split('/').filter(Boolean);
      const pathId = pathParts.length > 0 && !isNaN(pathParts[pathParts.length - 1]) ? pathParts[pathParts.length - 1] : null;
      const targetId = pathId || Q.get('id') || 1;
      const x = get(targetId) || P[0]; let q = 1;
      document.title = x.n + ' – Portman Dairy & Agro';
      const titleEl = $('#title');
      if (titleEl) titleEl.textContent = x.n;
      const pdEl = $('#pd');
      if (pdEl) {
        pdEl.innerHTML = `<div class="big" style="background:${x.bg}">${x.t ? `<span class="tag ${x.g ? 'g' : ''}">${x.t}</span>` : ''}<svg viewBox="0 0 100 130"><use href="#${x.s}"/></svg></div>
  <div><small>${x.c}</small><h1>${x.n}</h1><div class="stars">★★★★★<em>(${20 + x.id * 13} reviews)</em></div>
  <div class="price" style="margin-top:14px">${tk(x.p)}${x.o ? `<s>${tk(x.o)}</s>` : ''}</div><p>${D[x.c]}</p>
  <ul><li>100% natural, no additives</li><li>Packed fresh in small batches</li><li>Cash on delivery available</li></ul>
  <div class="row"><div class="qn"><button id="qm" aria-label="Decrease">−</button><span id="qv">1</span><button id="qp" aria-label="Increase">+</button></div><button class="btn primary" id="addq">Add to cart</button></div>
  <div class="meta">Category: ${x.c} · Delivery: 2–4 working days</div></div>`;
        $('#qm').onclick = () => { q = Math.max(1, q - 1); $('#qv').textContent = q }; $('#qp').onclick = () => { q++; $('#qv').textContent = q };
        $('#addq').onclick = e => { cart[x.id] = (cart[x.id] || 0) + q; commit(); e.target.textContent = 'Added ✓'; setTimeout(() => e.target.textContent = 'Add to cart', 1000) };
      }
      const relEl = $('#rel');
      if (relEl) relEl.innerHTML = P.filter(y => y.id !== x.id).sort((a, b) => (b.c === x.c) - (a.c === x.c)).slice(0, 4).map(card).join('');
    }

    const totals = () => `<div class="r"><span>Subtotal</span><span>${tk(sub())}</span></div><div class="r"><span>Delivery</span><span>${ship() ? tk(ship()) : 'Free'}</span></div><div class="r t"><span>Total</span><span>${tk(sub() + ship())}</span></div>`;

    if (pg === 'cart') {
      rerender = () => {
        const ids = Object.keys(cart);
        const cpEl = $('#cartpage');
        if (cpEl) {
          cpEl.innerHTML = ids.length ? `<div class="two"><table class="tbl"><thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr></thead><tbody>${ids.map(i => { const x = get(i), q = cart[i]; return `<tr><td><div class="pn"><div class="sw" style="background:${x.bg}"><svg viewBox="0 0 100 130"><use href="#${x.s}"/></svg></div>${x.n}</div></td><td>${tk(x.p)}</td><td><div class="qn"><button data-d="-1" data-id="${i}" aria-label="Decrease">−</button><span>${q}</span><button data-d="1" data-id="${i}" aria-label="Increase">+</button></div></td><td><b>${tk(x.p * q)}</b></td><td><button class="rm" data-rm="${i}">Remove</button></td></tr>` }).join('')}</tbody></table>
  <div class="box2"><h3>Order summary</h3>${totals()}<a class="btn primary" href="{{ url('/checkout') }}">Proceed to checkout</a></div></div>`
            : '<div class="ok"><h2>Your cart is empty</h2><p>Add some honey, nuts or healthy foods to get started.</p><a class="btn primary" href="{{ url('/products') }}">Browse products</a></div>';
        }
      };
      rerender();
    }

    if (pg === 'checkout') {
      const empty = '<div class="ok"><h2>Nothing to check out yet</h2><p>Your cart is empty.</p><a class="btn primary" href="{{ url('/products') }}">Browse products</a></div>';
      const chkEl = $('#chk');
      if (chkEl) {
        if (!cnt()) chkEl.outerHTML = empty;
        else {
          const osumEl = $('#osum');
          if (osumEl) osumEl.innerHTML = '<h3>Your order</h3>' + Object.keys(cart).map(i => `<div class="r"><span>${get(i).n} × ${cart[i]}</span><span>${tk(get(i).p * cart[i])}</span></div>`).join('') + totals();
          const coEl = $('#co');
          if (coEl) {
            coEl.onsubmit = e => {
              e.preventDefault(); const no = 'PDA-' + String(Date.now()).slice(-6); cart = {}; commit();
              chkEl.outerHTML = `<div class="ok"><h2>Thank you! Your order is placed.</h2><p>Order number <b>${no}</b>. We will call you to confirm your delivery.</p><a class="btn primary" href="{{ url('/') }}">Back to home</a></div>`;
            };
          }
        }
      }
    }

    if (pg === 'contact') {
      const cfEl = $('#cf');
      if (cfEl) {
        cfEl.onsubmit = e => {
          e.preventDefault();
          e.target.outerHTML = '<div class="ok"><h2>Message sent</h2><p>Thanks for writing to us. We will reply within one working day.</p></div>';
        };
      }
    }

    // Newsletter Subscription Integration
    (function () {
      const form = document.getElementById('newsletterForm');
      if (!form) return;

      const emailInput = document.getElementById('newsletterEmail');
      const submitBtn = document.getElementById('newsletterSubmitBtn');
      const feedback = document.getElementById('newsletterFeedback');

      function showToast(message, isSuccess) {
        document.querySelectorAll('.newsletter-toast').forEach(t => t.remove());
        const toast = document.createElement('div');
        toast.className = 'newsletter-toast';
        const borderColor = isSuccess ? '#2e7d32' : '#c62828';
        const iconBg = isSuccess ? '#e8f5e9' : '#ffebee';
        const iconSvg = isSuccess
          ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2e7d32" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>'
          : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c62828" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';

        toast.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;min-width:280px;max-width:380px;background:#fff;border-radius:12px;border-left:5px solid ' + borderColor + ';box-shadow:0 10px 30px rgba(0,0,0,0.12);padding:14px 18px;display:flex;align-items:center;gap:12px;font-family:inherit;opacity:0;transform:translateY(12px);transition:all 0.3s cubic-bezier(0.16, 1, 0.3, 1);';
        toast.innerHTML = '<div style="flex-shrink:0;width:34px;height:34px;border-radius:50%;background:' + iconBg + ';display:flex;align-items:center;justify-content:center;">' + iconSvg + '</div>' +
          '<div style="flex-grow:1;"><div style="font-size:13px;font-weight:700;color:#1e293b;margin-bottom:2px;">' + (isSuccess ? 'Newsletter' : 'Notice') + '</div><div style="font-size:12px;color:#475569;line-height:1.4;">' + message + '</div></div>' +
          '<button type="button" aria-label="Close" style="background:none;border:none;color:#94a3b8;font-size:20px;cursor:pointer;padding:0 4px;line-height:1;" onclick="this.closest(\'.newsletter-toast\').remove();">&times;</button>';

        document.body.appendChild(toast);
        requestAnimationFrame(() => {
          toast.style.opacity = '1';
          toast.style.transform = 'translateY(0)';
        });
        setTimeout(() => {
          toast.style.opacity = '0';
          toast.style.transform = 'translateY(12px)';
          setTimeout(() => toast.remove(), 300);
        }, 5000);
      }
      window.showNewsletterToast = showToast;

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const email = (emailInput.value || '').trim();
        if (!email) {
          if (feedback) {
            feedback.textContent = 'Please enter your email address.';
            feedback.style.color = '#b71c1c';
            feedback.style.display = 'block';
          }
          showToast('Please enter your email address.', false);
          return;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
          if (feedback) {
            feedback.textContent = 'Please enter a valid email address.';
            feedback.style.color = '#b71c1c';
            feedback.style.display = 'block';
          }
          showToast('Please enter a valid email address.', false);
          return;
        }

        const originalBtnText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Subscribing...';
        if (feedback) feedback.style.display = 'none';

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
          form.querySelector('input[name="_token"]')?.value;

        fetch(form.action, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({
            email: email,
            b_extra_field: form.querySelector('input[name="b_extra_field"]')?.value || ''
          })
        })
          .then(async res => {
            const data = await res.json().catch(() => ({}));
            return { ok: res.ok, status: res.status, data: data };
          })
          .then(result => {
            const isSuccess = result.ok && result.data && result.data.success;
            const msg = (result.data && result.data.message) ? result.data.message : (isSuccess ? 'Thank you for subscribing to our newsletter!' : 'Could not subscribe. Please try again.');

            if (feedback) {
              feedback.textContent = msg;
              feedback.style.color = isSuccess ? '#1b5e20' : '#b71c1c';
              feedback.style.display = 'block';
            }
            showToast(msg, isSuccess);

            if (isSuccess) {
              emailInput.value = '';
              submitBtn.textContent = 'Subscribed ✓';
              setTimeout(() => {
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
              }, 3000);
            } else {
              submitBtn.textContent = originalBtnText;
              submitBtn.disabled = false;
            }
          })
          .catch(err => {
            const errMsg = 'A network error occurred. Please try again later.';
            if (feedback) {
              feedback.textContent = errMsg;
              feedback.style.color = '#b71c1c';
              feedback.style.display = 'block';
            }
            showToast(errMsg, false);
            submitBtn.textContent = originalBtnText;
            submitBtn.disabled = false;
          });
      });
    })();

    (function initHeroSlider() {
      const slider = document.getElementById('hero-slider');
      const track = document.getElementById('hero-track');
      if (!slider || !track) return;
      const slides = Array.from(track.querySelectorAll('.hero-slide'));
      const total = slides.length;
      if (total === 0) return;

      const MotionLib = typeof window.Motion !== 'undefined' ? window.Motion : null;
      const animate = MotionLib && typeof MotionLib.animate === 'function' ? MotionLib.animate : null;
      const scroll = MotionLib && typeof MotionLib.scroll === 'function' ? MotionLib.scroll : null;
      const stagger = MotionLib && typeof MotionLib.stagger === 'function' ? MotionLib.stagger : null;
      const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const isLowWidth = window.innerWidth <= 768;
      const activeControls = [];

      // Split slide titles into word spans once for staggered reveal
      slides.forEach((slideEl) => {
        const titleEl = slideEl.querySelector('[data-anim="title"]');
        if (!titleEl || titleEl.dataset.splitDone === '1') return;
        const text = (titleEl.textContent || '').trim();
        if (!text) return;
        const words = text.split(/\s+/);
        titleEl.innerHTML = words.map((w) => `<span class="hero-word-wrap"><span class="hero-word">${w}</span></span>`).join(' ');
        titleEl.dataset.splitDone = '1';
      });

      const stopRunningAnimations = () => {
        while (activeControls.length) {
          const ctrl = activeControls.pop();
          try {
            if (ctrl && typeof ctrl.stop === 'function') ctrl.stop();
            else if (ctrl && typeof ctrl.cancel === 'function') ctrl.cancel();
          } catch (_e) { }
        }
      };

      const resetSlideToVisible = (slideEl) => {
        slideEl.querySelectorAll('[data-anim], .hero-word').forEach((el) => {
          el.style.opacity = '1';
          el.style.transform = 'none';
          el.style.filter = 'none';
          el.style.clipPath = 'none';
        });
      };

      const animateSlideContent = (slideEl) => {
        if (!slideEl) return;
        stopRunningAnimations();

        if (prefersReducedMotion || !animate) {
          resetSlideToVisible(slideEl);
          return;
        }

        const easeOutExpo = [0.22, 1, 0.36, 1];
        const imgEl = slideEl.querySelector('[data-anim="image"]');
        const subEl = slideEl.querySelector('[data-anim="subtitle"]');
        const titleEl = slideEl.querySelector('[data-anim="title"]');
        const wordEls = titleEl ? Array.from(titleEl.querySelectorAll('.hero-word')) : [];
        const descEl = slideEl.querySelector('[data-anim="desc"]');
        const ctaEl = slideEl.querySelector('[data-anim="cta"]');

        // 1. Background / Banner Image: Ken Burns zoom (1.12 -> 1) + subtle directional pan + opacity
        if (imgEl) {
          const startScale = isLowWidth ? 1.07 : 1.12;
          activeControls.push(animate(
            imgEl,
            { opacity: [0.35, 1] },
            { duration: 0.72, ease: easeOutExpo }
          ));
          activeControls.push(animate(
            imgEl,
            { scale: [startScale, 1], x: [12, 0], y: [-6, 0] },
            { duration: 5.2, ease: easeOutExpo }
          ));
        }

        // 2. Subtitle / Eyebrow
        if (subEl) {
          activeControls.push(animate(
            subEl,
            { opacity: [0, 1], y: [14, 0] },
            { duration: 0.45, delay: 0.06, ease: easeOutExpo }
          ));
        }

        // 3. Title: staggered word reveal with opacity, y, blur, and clip-path mask
        let descDelay = 0.24;
        if (wordEls.length > 0) {
          const wordDelay = stagger ? stagger(0.05, { startDelay: 0.1 }) : 0.12;
          activeControls.push(animate(
            wordEls,
            {
              opacity: [0, 1],
              y: [22, 0],
              filter: isLowWidth ? ['blur(2px)', 'blur(0px)'] : ['blur(5px)', 'blur(0px)'],
              clipPath: ['inset(0 0 100% 0)', 'inset(0 0 0% 0)']
            },
            { duration: 0.56, delay: wordDelay, ease: easeOutExpo }
          ));
          descDelay = Math.min(0.46, 0.16 + wordEls.length * 0.045);
        } else if (titleEl) {
          activeControls.push(animate(
            titleEl,
            { opacity: [0, 1], y: [22, 0] },
            { duration: 0.56, delay: 0.1, ease: easeOutExpo }
          ));
        }

        // 4. Description: slightly slower fade-in after heading
        if (descEl) {
          activeControls.push(animate(
            descEl,
            {
              opacity: [0, 1],
              y: [18, 0],
              filter: isLowWidth ? ['none', 'none'] : ['blur(3px)', 'blur(0px)']
            },
            { duration: 0.66, delay: descDelay, ease: easeOutExpo }
          ));
        }

        // 5. CTA Button: appears last with subtle scale + upward movement
        if (ctaEl) {
          activeControls.push(animate(
            ctaEl,
            { opacity: [0, 1], y: [14, 0], scale: [0.94, 1] },
            { duration: 0.5, delay: descDelay + 0.14, ease: easeOutExpo }
          ));
        }
      };

      // Subtle scroll-linked parallax on hero content & artwork (when Motion.scroll is available)
      if (!prefersReducedMotion && animate && scroll && !isLowWidth) {
        try {
          slider.querySelectorAll('.hero-content').forEach((el) => {
            scroll(animate(el, { y: [0, -18] }), {
              target: slider,
              offset: ['start start', 'end start']
            });
          });
          slider.querySelectorAll('.hero-art').forEach((el) => {
            scroll(animate(el, { y: [0, 26] }), {
              target: slider,
              offset: ['start start', 'end start']
            });
          });
        } catch (_e) { }
      }

      // Smooth Motion hover interactions for CTA buttons and arrows
      if (!prefersReducedMotion && animate) {
        slider.querySelectorAll('.hero .btn.primary').forEach((btn) => {
          btn.addEventListener('mouseenter', () => animate(btn, { scale: 1.03, y: -2 }, { duration: 0.2 }));
          btn.addEventListener('mouseleave', () => animate(btn, { scale: 1, y: 0 }, { duration: 0.2 }));
        });
        slider.querySelectorAll('.hero-arrow').forEach((arrow) => {
          arrow.addEventListener('mouseenter', () => animate(arrow, { scale: 1.08 }, { duration: 0.18 }));
          arrow.addEventListener('mouseleave', () => animate(arrow, { scale: 1 }, { duration: 0.18 }));
          arrow.addEventListener('mousedown', () => animate(arrow, { scale: 0.94 }, { duration: 0.1 }));
          arrow.addEventListener('mouseup', () => animate(arrow, { scale: 1.08 }, { duration: 0.12 }));
        });
      }

      animateSlideContent(slides[0]);
      if (total <= 1) return;

      const prevBtn = document.getElementById('hero-prev');
      const nextBtn = document.getElementById('hero-next');
      const drops = Array.from(slider.querySelectorAll('.hero-drop'));
      let current = 0;
      let timer = null;
      let touchStartX = 0;
      let touchStartY = 0;

      const animateWaterDrops = (activeIdx) => {
        drops.forEach((d, idx) => {
          const isActive = idx === activeIdx;
          d.classList.toggle('active', isActive);
          d.setAttribute('aria-selected', isActive ? 'true' : 'false');
          if (!prefersReducedMotion && animate) {
            animate(
              d,
              isActive ? { scale: [0.95, 1.44, 1.38], rotate: 45 } : { scale: 1, rotate: 45 },
              { duration: 0.34, ease: [0.22, 1, 0.36, 1] }
            );
          }
        });
      };

      const goTo = (index) => {
        const nextIdx = (index + total) % total;
        if (nextIdx === current) return;
        current = nextIdx;
        track.style.transform = `translate3d(-${current * 100}%, 0, 0)`;
        slides.forEach((s, idx) => s.classList.toggle('is-active', idx === current));
        animateWaterDrops(current);
        animateSlideContent(slides[current]);
      };

      const stopAutoplay = () => {
        if (timer) {
          clearInterval(timer);
          timer = null;
        }
      };

      const startAutoplay = () => {
        stopAutoplay();
        if (prefersReducedMotion) return;
        timer = setInterval(() => goTo(current + 1), 5500);
      };

      const manualGo = (index) => {
        goTo(index);
        startAutoplay();
      };

      if (prevBtn) prevBtn.addEventListener('click', () => manualGo(current - 1));
      if (nextBtn) nextBtn.addEventListener('click', () => manualGo(current + 1));
      drops.forEach((d) => {
        d.addEventListener('click', () => manualGo(Number(d.dataset.slide || 0)));
      });

      slider.addEventListener('mouseenter', stopAutoplay);
      slider.addEventListener('mouseleave', startAutoplay);

      slider.addEventListener('touchstart', (e) => {
        if (!e.touches || !e.touches.length) return;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
      }, { passive: true });

      slider.addEventListener('touchend', (e) => {
        if (!e.changedTouches || !e.changedTouches.length) return;
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy)) {
          manualGo(dx < 0 ? current + 1 : current - 1);
        }
      }, { passive: true });

      startAutoplay();
    })();

    commit();
  </script>
</body>

</html>