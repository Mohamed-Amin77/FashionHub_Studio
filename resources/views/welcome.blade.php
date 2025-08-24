@extends('layouts.app')

@section('title', 'FashionHub')

@section('content')
  <section class="section" style="margin-top:0">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h2 style="margin:0">Onze Collectie</h2>
      <a href="{{ route('products.index') }}" style="text-decoration:none"><span class="muted">Bekijk alles →</span></a>
    </div>

    <div class="grid grid-3">
      @forelse($products as $product)
        <article class="card">
          <a href="{{ route('products.show', $product->slug ?? $product->id) }}" style="text-decoration:none; color:inherit">
            <div class="card-media">
              @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover">
              @else
                <div style="width:100%; height:100%; display:grid; place-items:center; color:#6b7280; background:#f3f4f6">Geen afbeelding</div>
              @endif
            </div>
            <div class="card-body">
              <strong>{{ $product->name }}</strong>
              <div class="stack" style="justify-content:space-between">
                <span class="muted">{{ ucfirst($product->category ?? 'Fashion') }}</span>
                <span class="price">€{{ number_format($product->price, 2, ',', '.') }}</span>
              </div>
            </div>
          </a>

          @auth
            <form action="{{ route('cart.add') }}" method="POST" class="product-form">
              @csrf
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <input type="hidden" name="color" value="default">
              <input class="field" type="text" name="size" placeholder="Maat" required>
              <input class="field qty" type="number" name="quantity" min="1" value="1">
              <button class="btn btn-primary" type="submit">In winkelmand</button>
            </form>
          @else
            <div style="padding: 0 14px 14px 14px">
              <a class="btn btn-primary" href="{{ route('login') }}" style="width:100%">Inloggen om te bestellen</a>
            </div>
          @endauth
        </article>
      @empty
        <p class="muted" style="text-align:center">Sorry, momenteel geen producten beschikbaar.</p>
      @endforelse
    </div>
  </section>

  <section class="section" style="margin-top:24px">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h2 style="margin:0">Laatste nieuws</h2>
      <a href="{{ route('news.index') }}" style="text-decoration:none"><span class="muted">Alle nieuws →</span></a>
    </div>

    <div class="grid grid-3">
      @foreach($newsItems as $item)
        <article class="card">
          <a href="{{ route('news.show', $item) }}" style="text-decoration:none; color:inherit">
            <div class="card-media" style="aspect-ratio: 16 / 10">
              @if($item->image_path)
                <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->title }}" style="width:100%; height:100%; object-fit:cover">
              @else
                <div style="width:100%; height:100%; display:grid; place-items:center; color:#6b7280; background:#f3f4f6">Geen afbeelding</div>
              @endif
            </div>
            <div class="card-body">
              <strong>{{ $item->title }}</strong>
              <p class="muted" style="margin:.25rem 0">{{ Str::limit(strip_tags($item->content), 100) }}</p>
              <small class="muted">{{ optional($item->published_at)->format('d-m-Y') }}</small>
            </div>
          </a>
        </article>
      @endforeach
    </div>
  </section>
@endsection
