@extends('admin.layout')
@section('title', 'Bestellingen – FashionHub Studio.')

@section('content')
<section class="section" style="margin-top:0">
  <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
    <h1 style="margin:0">Bestellingen</h1>
    <span class="muted">{{ $orders->total() ?? $orders->count() }} totaal</span>
  </div>

  @if($orders->isEmpty())
    <p class="muted" style="margin: 8px 0 0">Er zijn nog geen bestellingen.</p>
  @else
    <article class="card" style="overflow:hidden">
      <div style="overflow:auto">
        <table style="width:100%; border-collapse:collapse;">
          <thead>
            <tr style="background:rgba(255,255,255,.04);">
              <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Order ID</th>
              <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Gebruiker</th>
              <th style="text-align:left; padding:10px 12px;">Details</th>
              <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Datum</th>
              <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Acties</th>
            </tr>
          </thead>
          <tbody>
            @foreach($orders as $order)
              @php
                $snippet = \Illuminate\Support\Str::limit($order->details, 60);
              @endphp
              <tr style="border-top:1px solid rgba(255,255,255,.06);">
                <td style="padding:10px 12px;">#{{ $order->id }}</td>
                <td style="padding:10px 12px;">
                  <div style="display:flex; flex-direction:column">
                    <strong>{{ $order->user->name }}</strong>
                    <small class="muted">{{ $order->user->email }}</small>
                  </div>
                </td>
                <td style="padding:10px 12px; color:var(--text);">{{ $snippet }}</td>
                <td style="padding:10px 12px;" class="muted">{{ $order->created_at->format('d-m-Y') }}</td>
                <td style="padding:10px 12px;">
                  <div class="stack">
                    <a class="btn btn-muted" href="{{ route('admin.orders.show', $order) }}">Bekijken</a>

                    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
                          onsubmit="return confirm('Bestelling #{{ $order->id }} verwijderen?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
                        Verwijder
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </article>

    <div style="margin-top:12px; display:flex; justify-content:flex-end;">
      {{ $orders->links() }}
    </div>
  @endif
</section>
@endsection
