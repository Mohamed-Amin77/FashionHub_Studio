<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Bestelbevestiging</title>
  <style>
    body{margin:0;background:#f5f6f8;color:#111;font-family:Arial, Helvetica, sans-serif}
    .wrap{max-width:680px;margin:0 auto;padding:24px}
    .card{background:#ffffff;border:1px solid #e6e8ee;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.06);padding:20px}
    .brand{display:flex;align-items:center;gap:8px;margin:0 0 16px 0}
    .logo{width:34px;height:34px;border-radius:8px;background:#8B0000;display:inline-block}
    .brand h1{font-size:18px;line-height:1.2;margin:0}
    h2{font-size:18px;margin:14px 0;color:#8B0000}
    .muted{color:#6b7280}
    .meta{margin:10px 0 16px 0}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eef0f5;text-align:left;font-size:14px}
    th{background:#fafbfc;font-weight:bold}
    .right{text-align:right}
    .total-row td{border-top:2px solid #e6e8ee;font-weight:bold}
    .footer{margin-top:16px;font-size:12px;color:#6b7280}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="brand">
        <span class="logo"></span>
        <h1>FashionHub Studio</h1>
      </div>

      <h2>Bedankt voor je bestelling!</h2>

      <div class="meta">
        <div><strong>Ordernummer:</strong> {{ $order->id }}</div>
        <div class="muted">Datum: {{ optional($order->created_at)->format('d-m-Y H:i') }}</div>
      </div>

      @php
        // Probeer een paar veelvoorkomende relaties
        $items = collect($order->items ?? ($order->orderItems ?? ($order->products ?? [])));
      @endphp

      @if($items->isEmpty())
        <p class="muted">Er zijn geen producten gevonden in je bestelling.</p>
      @else
        <table role="presentation" aria-hidden="true">
          <thead>
            <tr>
              <th>Product</th>
              <th class="right">Aantal</th>
              <th class="right">Prijs</th>
            </tr>
          </thead>
          <tbody>
            @foreach($items as $item)
              @php
                $name  = $item->product->name ?? $item->name ?? 'Onbekend product';
                $qty   = $item->quantity ?? ($item->pivot->quantity ?? 1);
                $price = $item->price ?? ($item->pivot->price ?? 0);
              @endphp
              <tr>
                <td>{{ $name }}</td>
                <td class="right">{{ $qty }}</td>
                <td class="right">€{{ number_format($price, 2, ',', '.') }}</td>
              </tr>
            @endforeach

            @php
              // Optioneel totaal (pas aan jouw model aan)
              $calcTotal = $items->sum(function($i){
                $q = $i->quantity ?? ($i->pivot->quantity ?? 1);
                $p = $i->price    ?? ($i->pivot->price ?? 0);
                return $q * $p;
              });
              $orderTotal = $order->total ?? $calcTotal;
            @endphp
            <tr class="total-row">
              <td colspan="2">Totaal</td>
              <td class="right">€{{ number_format($orderTotal, 2, ',', '.') }}</td>
            </tr>
          </tbody>
        </table>
      @endif

      <p style="margin-top:16px">We hopen dat je geniet van je aankoop!<br>Met vriendelijke groet,<br>FashionHub Studio</p>

      <p class="footer">Deze mail is automatisch verzonden. Reageren op dit bericht is niet mogelijk.</p>
    </div>
  </div>
</body>
</html>
