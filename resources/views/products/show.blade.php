@extends('layouts.app')

@section('title', $product->name)

@section('content')
  <section class="section" style="display:grid; gap:24px; grid-template-columns: 1fr 1fr">
    <div class="card" style="border:1px solid rgba(255,255,255,.08)">
      <div class="card-media" style="aspect-ratio: 4 / 5">
        @if($product->image)
          <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover">
        @else
          <div class="placeholder">Geen afbeelding</div>
        @endif
      </div>
    </div>

    <div>
      <a href="{{ route('products.index') }}" class="link" style="text-decoration:none"><span class="muted">← Terug naar shop</span></a>

      <h1 style="margin:.25rem 0 0">{{ $product->name }}</h1>
      <div class="stack" style="justify-content:space-between; margin:.5rem 0 1rem">
        <span class="muted">{{ ucfirst($product->category ?? 'Fashion') }}</span>
        <span class="price" style="font-size:1.4rem">€{{ number_format($product->price, 2, ',', '.') }}</span>
      </div>

      <p class="muted" style="margin:0 0 1rem">
        {{ $product->description ?? '—' }}
      </p>

      @auth
        <form action="{{ route('cart.add') }}" method="POST" style="display:grid; gap:.75rem; max-width:420px">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">

          <div class="grid" style="grid-template-columns: 1fr 1fr; gap:.5rem">
            <input class="field" type="text" name="size"  placeholder="Maat"  required>
            <input class="field" type="text" name="color" placeholder="Kleur" required>
          </div>

          <div class="grid" style="grid-template-columns: 120px 1fr; gap:.5rem">
            <input class="field" type="number" name="quantity" min="1" value="1">
            <button class="btn btn-primary" type="submit">In winkelmand</button>
          </div>
        </form>
      @else
        <a class="btn btn-primary" href="{{ route('login') }}">Inloggen om te bestellen</a>
      @endauth>
    </div>
  </section>
@endsection
