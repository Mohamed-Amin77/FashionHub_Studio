@extends('layouts.user')
@section('title','Winkelwagen')

@section('content')
<div style="max-width:900px;margin:2rem auto;">
  <h1 style="color:#2C3E50;text-align:center;margin-bottom:1rem;">Winkelwagen</h1>

  @if(session('success'))
    <div style="background:#e6ffe6;color:#065f46;padding:1rem;border-radius:6px;margin-bottom:1rem;">
      {{ session('success') }}
    </div>
  @endif

  @php
    $cart = $cart ?? [];
  @endphp

  @if(empty($cart))
    <p style="text-align:center;color:#777;">Je winkelwagen is leeg.</p>
  @else
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#f3f4f6;">
          <th style="padding:.75rem;text-align:left;">Item</th>
          <th style="padding:.75rem;">Opties</th>
          <th style="padding:.75rem;">Aantal</th>
          <th style="padding:.75rem;">Prijs</th>
          <th style="padding:.75rem;">Totaal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($cart as $key => $line)
          @php $lineTotal = $line['unit_price'] * $line['quantity']; @endphp
          <tr style="border-bottom:1px solid #e5e7eb;">
            <td style="padding:.75rem;">{{ $line['name'] }}</td>
            <td style="padding:.75rem; text-align:center;">
              <small>Maat: {{ $line['size'] ?? '—' }}, Kleur: {{ $line['color'] ?? '—' }}</small>
            </td>
            <td style="padding:.75rem; text-align:center;">
              <form action="{{ route('cart.update') }}" method="POST" style="display:inline-flex; gap:.5rem; align-items:center;">
                @csrf
                <input type="hidden" name="key" value="{{ $key }}">
                <input type="number" name="quantity" min="0" value="{{ $line['quantity'] }}" style="width:70px;">
                <button type="submit" style="padding:.35rem .6rem;">Update</button>
              </form>
            </td>
            <td style="padding:.75rem; text-align:right;">€ {{ number_format($line['unit_price'],2,',','.') }}</td>
            <td style="padding:.75rem; text-align:right;">€ {{ number_format($lineTotal,2,',','.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div style="display:flex;justify-content:space-between;margin-top:1rem;">
      <form action="{{ route('cart.clear') }}" method="POST">
        @csrf
        <button type="submit" style="background:#9ca3af;color:#fff;padding:.6rem .9rem;border:none;border-radius:6px;">Winkelwagen leegmaken</button>
      </form>

      <div>
        <strong>Totaal:</strong>
        € {{ number_format($total,2,',','.') }}
        <a href="{{ route('checkout.show') }}" style="margin-left:1rem;background:#2563eb;color:#fff;padding:.6rem .9rem;border-radius:6px;">Afrekenen</a>
      </div>
    </div>
  @endif
</div>
@endsection
