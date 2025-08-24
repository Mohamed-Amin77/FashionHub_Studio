<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <title>Nieuw contactbericht</title>
  <style>
    /* Basic, email-safe styles */
    body{margin:0;background:#f5f6f8;color:#111;font-family:Arial, Helvetica, sans-serif}
    .wrap{max-width:680px;margin:0 auto;padding:24px}
    .card{background:#ffffff;border:1px solid #e6e8ee;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.06);padding:20px}
    .brand{display:flex;align-items:center;gap:8px;margin:0 0 16px 0}
    .logo{width:34px;height:34px;border-radius:8px;background:#8B0000;display:inline-block}
    .brand h1{font-size:18px;line-height:1.2;margin:0}
    h2{font-size:18px;margin:0 0 12px 0;color:#8B0000}
    .row{margin:6px 0}
    .label{font-weight:bold}
    .box{margin-top:10px;padding:12px;background:#f9fafb;border:1px solid #eceff4;border-radius:8px;white-space:pre-wrap}
    .muted{color:#6b7280}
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

      <h2>Nieuw contactbericht ontvangen</h2>

      <p class="row"><span class="label">Naam:</span> {{ $data->name }}</p>
      <p class="row"><span class="label">E-mail:</span> {{ $data->email }}</p>
      @if(!empty($data->subject))
        <p class="row"><span class="label">Onderwerp:</span> {{ $data->subject }}</p>
      @endif

      <div class="box">{{ $data->message }}</div>

      <p class="footer">Je ontvangt dit bericht omdat je bent ingesteld als ontvanger voor contactformulieren.</p>
    </div>
  </div>
</body>
</html>
