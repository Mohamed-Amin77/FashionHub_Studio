@extends('admin.layout')
@section('title', 'Producten beheren – Admin')

@section('content')
  <article class="card">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:12px">
        <h3 style="margin:0">Product-overzicht</h3>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">+ Nieuw product</a>
      </div>

      @if (session('success'))
        <div style="background:#0f1a13; border:1px solid #1b3f2a; color:#0f5132; padding:12px; border-radius:12px; margin-bottom:12px">
          {{ session('success') }}
        </div>
      @endif

      @if($products->isEmpty())
        <p class="muted">Geen producten gevonden.</p>
      @else
        <table style="width:100%; border-collapse:collapse;">
          <thead>
            <tr>
              <th style="padding:.6rem; text-align:left;">Foto</th>
              <th style="padding:.6rem; text-align:left;">Naam</th>
              <th style="padding:.6rem; text-align:left;">Prijs</th>
              <th style="padding:.6rem; text-align:left;">Acties</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $product)
              @php
                $src = $product->image_path
                      ? asset('storage/'.$product->image_path)
                      : ($product->image ? asset($product->image) : null);
              @endphp
              <tr style="border-top:1px solid rgba(255,255,255,.08);">
                <td style="padding:.6rem;">
                  @if($src)
                    <div style="width:52px; height:52px; border-radius:8px; overflow:hidden; background:#0f1014;">
                      <img src="{{ $src }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                  @else
                    <div class="placeholder" style="width:52px; height:52px; border-radius:8px;">—</div>
                  @endif
                </td>
                <td style="padding:.6rem;">{{ $product->name }}</td>
                <td style="padding:.6rem;">€ {{ number_format($product->price, 2, ',', '.') }}</td>
                <td style="padding:.6rem; white-space:nowrap;">
                  <a class="btn btn-ghost" href="{{ route('admin.products.edit', $product) }}">Bewerk</a>
                  <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-ghost" style="color:#ff8c8c"
                            onclick="return confirm('Product “{{ $product->name }}” verwijderen?')" type="submit">
                      Verwijder
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div style="margin-top:12px; text-align:center;">
          {{ $products->links() }}
        </div>
      @endif
    </div>
  </article>
@endsection
