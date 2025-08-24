@extends('admin.layout')
@section('title', 'Nieuw product – Admin')

@section('content')
  <article class="card">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:12px">
        <h3 style="margin:0">Nieuw product</h3>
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

      <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
            class="stack" style="flex-direction:column; align-items:stretch; gap:12px">
        @csrf

        <div>
          <label for="name" style="display:block; font-weight:600; margin-bottom:.35rem;">Naam</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" required class="field">
        </div>

        <div class="stack" style="gap:12px">
          <div style="flex:1">
            <label for="price" style="display:block; font-weight:600; margin-bottom:.35rem;">Prijs (€)</label>
            <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" required class="field">
          </div>
          <div style="flex:1">
            <label for="image_path" style="display:block; font-weight:600; margin-bottom:.35rem;">Afbeelding (optioneel)</label>
            <input id="image_path" name="image_path" type="file" accept="image/*" class="field" style="padding:.45rem;">
          </div>
        </div>

        <div class="stack" style="gap:10px; margin-top:4px">
          <button class="btn btn-primary" type="submit">Opslaan</button>
          <a class="btn btn-ghost" href="{{ route('admin.products.index') }}">Annuleren</a>
        </div>
      </form>
    </div>
  </article>
@endsection
