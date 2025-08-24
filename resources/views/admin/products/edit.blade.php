@extends('admin.layout')
@section('title', 'Product bewerken – Admin')

@section('content')
  <article class="card">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:12px">
        <h3 style="margin:0">Product bewerken: {{ $product->name }}</h3>
        <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">← Terug</a>
      </div>

      @if($errors->any())
        <div style="background:#1a1212; border:1px solid #4a2323; color:#ffb4b4; padding:12px; border-radius:12px; margin-bottom:12px">
          <strong>Controleer de invoer</strong>
          <ul style="margin:.5rem 0 0 1rem;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @php
        $src = $product->image_path
              ? asset('storage/'.$product->image_path)   // door admin geüpload
              : ($product->image ? asset($product->image) : null); // uit seeder/public
      @endphp

      <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
            class="stack" style="flex-direction:column; align-items:stretch; gap:12px">
        @csrf
        @method('PUT')

        <div class="stack" style="gap:16px; align-items:flex-start">
          <div style="width:120px; height:120px; border-radius:12px; overflow:hidden; background:#0f1014; flex-shrink:0">
            @if($src)
              <img src="{{ $src }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
            @else
              <div class="placeholder">Geen afbeelding</div>
            @endif
          </div>

          <div style="flex:1">
            <label for="image_path" style="display:block; font-weight:600; margin-bottom:.35rem;">Nieuwe afbeelding (optioneel)</label>
            <input id="image_path" name="image_path" type="file" accept="image/*" class="field" style="padding:.45rem;">
            <small class="muted">Laat leeg om huidige afbeelding te behouden.</small>
          </div>
        </div>

        <div>
          <label for="name" style="display:block; font-weight:600; margin-bottom:.35rem;">Naam</label>
          <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required class="field">
        </div>

        <div>
          <label for="price" style="display:block; font-weight:600; margin-bottom:.35rem;">Prijs (€)</label>
          <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" required class="field">
        </div>

        <div class="stack" style="gap:10px; margin-top:4px">
          <button class="btn btn-primary" type="submit">Bijwerken</button>
          <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">Annuleren</a>
        </div>
      </form>
    </div>
  </article>
@endsection
