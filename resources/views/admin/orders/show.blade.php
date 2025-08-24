@extends('admin.layout')
@section('title', 'Bestelling #'.$order->id.' – FashionHub Studio.')

@section('content')
<section class="section" style="margin-top:0">
  <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
    <h1 style="margin:0">Bestelling #{{ $order->id }}</h1>

    <div class="stack">
      <a class="btn btn-muted" href="{{ route('admin.orders.index') }}">← Terug naar bestellingen</a>

      <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
            onsubmit="return confirm('Bestelling #{{ $order->id }} verwijderen?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
          Verwijder
        </button>
      </form>
    </div>
  </div>

  <div class="grid" style="grid-template-columns: repeat(2, minmax(0,1fr)); gap:16px">
    <article class="card">
      <div class="card-body">
        <strong style="display:block; margin-bottom:.25rem;">Klant</strong>
        <div class="muted" style="margin-bottom:.5rem">{{ $order->user->email }}</div>
        <div class="stack" style="justify-content:space-between">
          <span><strong>Naam</strong></span>
          <span>{{ $order->user->name }}</span>
        </div>
      </div>
    </article>

    <article class="card">
      <div class="card-body">
        <strong style="display:block; margin-bottom:.25rem;">Meta</strong>
        <div class="stack" style="justify-content:space-between">
          <span class="muted">Geplaatst op</span>
          <span>{{ $order->created_at->format('d-m-Y H:i') }}</span>
        </div>
        @if($order->updated_at)
          <div class="stack" style="justify-content:space-between; margin-top:.35rem">
            <span class="muted">Laatst bijgewerkt</span>
            <span>{{ $order->updated_at->format('d-m-Y H:i') }}</span>
          </div>
        @endif
      </div>
    </article>
  </div>

  <article class="card" style="margin-top:16px">
    <div class="card-body">
      <strong style="display:block; margin-bottom:.5rem;">Details bestelling</strong>
      <div style="padding:12px; background:#1a1b21; border:1px solid rgba(255,255,255,.08); border-radius:10px;">
        <pre style="margin:0; white-space:pre-wrap; font-family:inherit; color:var(--text)">{{ $order->details }}</pre>
      </div>
    </div>
  </article>
</section>
@endsection
