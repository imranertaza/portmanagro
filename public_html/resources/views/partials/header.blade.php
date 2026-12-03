{{-- Portman Agro Template Header Partial --}}
<div class="topbar">
  <div class="wrap">
    <span>Free delivery on orders over ৳3,000.</span>
    <span>Call us: +880 1700-000000</span>
  </div>
</div>

<header class="portman-header">
  <div class="wrap head">
    <a class="logo" href="{{ url('/') }}">
      <img src="{{ asset('assets/portmanagro/image/WEb-Header-logo.webp') }}" alt="Portman Dairy &amp; Agro">
    </a>

    <form class="search" action="{{ url('/shop') }}" role="search">
      <input type="search" name="q" placeholder="Search honey, nuts, seeds…" aria-label="Search products" value="{{ request('q') }}">
      <button type="submit">Search</button>
    </form>

    <div class="tools">
      <a href="{{ url('/contact') }}">Help</a>
      <a class="cart-btn" href="{{ url('/cart') }}">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 4h2l2.4 11h10.2L20 7H6"/>
          <circle cx="9" cy="19.5" r="1.5"/>
          <circle cx="17" cy="19.5" r="1.5"/>
        </svg>
        Cart <b id="count">0</b>
      </a>
    </div>
  </div>

  <nav>
    <div class="wrap">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/shop') }}">All products</a>
      <a href="{{ url('/shop?cat=Honey') }}">Honey</a>
      <a href="{{ url('/shop?cat=' . urlencode('Nuts & seeds')) }}">Nuts &amp; seeds</a>
      <a href="{{ url('/shop?cat=' . urlencode('Healthy foods')) }}">Healthy foods</a>
      <a href="{{ url('/shop?cat=' . urlencode('Natural foods')) }}">Natural foods</a>
      <a href="{{ url('/about') }}">About us</a>
      <a href="{{ url('/contact') }}">Contact</a>
      <a class="sale" href="{{ url('/shop?cat=Honey') }}">Honey sale</a>
    </div>
  </nav>
</header>

