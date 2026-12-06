{{-- ============================================================
Portman Agro – Template Home Page (index.blade.php)
Auto-generated from portmanagro_template/index.html
Reuses header partial from themes/default
============================================================ --}}
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Portman Dairy &amp; Agro – Natural Honey, Nuts &amp; Healthy Foods</title>

  {{-- Header styles (Google Fonts + header CSS) --}}
  @include('themes.default.partials.header_styles')

  {{-- Home page styles --}}
  <link rel="stylesheet" href="{{ asset('themes/default/assets/portmanagro/css/home.css') }}">

  <link rel="icon" href="{{ getImageUrl($settings['store_icon'] ?? theme_asset('img/favicon.png')) }}" type="image/x-icon">
</head>

<body data-pg="home">

  {{-- Reuse previously integrated header partial --}}
  @include('themes.default.partials.header')

  <main>
    {{-- Hero Section --}}
    <section class="hero">
      <div class="wrap">
        <div>
          <h1>Pure food, straight from the farm.</h1>
          <p>Raw honey, fresh nuts and wholesome pantry staples from Portman Dairy &amp; Agro, grown and packed with
            care.</p>
          <a class="btn primary" href="#shop">Shop now</a><a class="btn ghost" href="#story">Our story</a>
        </div>
        <div class="hero-art" aria-hidden="true">
          <div class="disc"></div>
          <div class="disc in"></div>
          <svg class="j3">
            <use href="#bag" />
          </svg>
          <svg class="j1">
            <use href="#jar" />
          </svg>
          <svg class="j2">
            <use href="#pack" />
          </svg>
          <div class="badge">
            <div>100%<small>natural &amp; raw</small></div>
          </div>
        </div>
      </div>
    </section>

    {{-- Perks Bar --}}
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

    {{-- Shop by Category --}}
    <section class="block">
      <div class="wrap">
        <div class="sec-head">
          <h2>Shop by category</h2>
        </div>
        <div class="cats">
          <a class="cat c1" href="{{ url('/shop?cat=Honey') }}"><svg>
              <use href="#jar" />
            </svg>
            <h3>Honey</h3><span>Raw, forest &amp; flower</span>
          </a>
          <a class="cat c2" href="{{ url('/shop?cat=' . urlencode('Nuts & seeds')) }}"><svg>
              <use href="#bag" />
            </svg>
            <h3>Nuts &amp; seeds</h3><span>Roasted and raw</span>
          </a>
          <a class="cat c3" href="{{ url('/shop?cat=' . urlencode('Healthy foods')) }}"><svg>
              <use href="#pack" />
            </svg>
            <h3>Healthy foods</h3><span>Oats, grains &amp; dates</span>
          </a>
          <a class="cat c4" href="{{ url('/shop?cat=' . urlencode('Natural foods')) }}"><svg>
              <use href="#bottle" />
            </svg>
            <h3>Natural foods</h3><span>Oils, ghee &amp; more</span>
          </a>
        </div>
      </div>
    </section>

    {{-- Best Sellers (dynamically rendered by JS) --}}
    <section class="block" id="shop">
      <div class="wrap">
        <div class="sec-head">
          <h2>Best sellers</h2><a href="{{ url('/shop') }}">View all products</a>
        </div>
        <div class="grid" id="products"></div>
      </div>
    </section>

    {{-- Promo / Offer Banner --}}
    <section class="promo" id="offer">
      <div class="wrap">
        <div class="box">
          <div class="txt">
            <h2>Honey harvest sale: 20% off all raw honey</h2>
            <p>Fresh from this season's harvest. Stock up while the offer lasts.</p>
            <a class="btn" href="{{ url('/shop?cat=Honey') }}">Shop honey</a>
          </div>
          <div class="art"><b>20%<small>off this week</small></b></div>
        </div>
      </div>
    </section>

    {{-- Our Story --}}
    <section class="block" id="story">
      <div class="wrap">
        <div class="story">
          <div class="vis"><img src="{{ asset('themes/default/assets/portmanagro/image/No-Background-logo.png') }}"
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
      {{-- Customer Reviews --}}
      <section class="block">
        <div class="wrap">
          <div class="sec-head">
            <h2>What customers say</h2>
          </div>
          <div class="reviews">
            @foreach($customerTestimonials as $testimonial)
              <div class="rev">
                <span
                  class="stars">{{ str_repeat('★', (int) ($testimonial->rating ?? 5)) }}{{ str_repeat('☆', max(0, 5 - (int) ($testimonial->rating ?? 5))) }}</span>
                <p>{{ $testimonial->quote }}</p>
                @if($testimonial->avatar_url)
                  <div style="display: flex; align-items: center; gap: 12px; margin-top: 10px;">
                    <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->name }}"
                      style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex-shrink: 0;"
                      loading="lazy">
                    <div>
                      <b>{{ $testimonial->name }}</b>
                      @if($testimonial->designation)
                        <span>{{ $testimonial->designation }}</span>
                      @endif
                    </div>
                  </div>
                @else
                  <b>{{ $testimonial->name }}</b>
                  @if($testimonial->designation)
                    <span>{{ $testimonial->designation }}</span>
                  @endif
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    {{-- Newsletter --}}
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

  {{-- Footer --}}
  @include('themes.default.partials.footer')

  {{-- Home page scripts --}}
  <script src="{{ asset('themes/default/assets/portmanagro/js/home.js') }}" defer></script>
  @include('themes.default.partials.header_scripts')

  <script>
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
  </script>
</body>

</html>