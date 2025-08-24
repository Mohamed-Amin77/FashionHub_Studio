<!-- <nav class="container" style="display:flex; gap:.35rem; padding-block:10px; justify-content:center; flex-wrap:wrap">
  <a class="link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
  <a class="link {{ request()->routeIs('news.*') ? 'active' : '' }}" href="{{ route('news.index') }}">Nieuws</a>
  <a class="link {{ request()->routeIs('faq.*') ? 'active' : '' }}" href="{{ route('faq.public') }}">FAQ</a>
  <a class="link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.form') }}">Contact</a> -->

  <!-- Authenticated users -->
  <!-- @auth
    <a class="link {{ request()->is('cart') ? 'active' : '' }}" href="{{ url('/cart') }}">Winkelmand</a>
    <a class="link {{ request()->is('checkout') ? 'active' : '' }}" href="{{ url('/checkout') }}">Checkout</a>
    <a class="link {{ request()->routeIs('orders.*') && !request()->is('admin/orders*') ? 'active' : '' }}" href="{{ url('/orders') }}">Mijn bestellingen</a>
  @endauth -->

  <!-- Admin -->
  <!-- @auth
    @if(auth()->user()->isAdmin())
      <a class="link {{ request()->is('admin/*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Admin</a>
    @endif
  @endauth -->

