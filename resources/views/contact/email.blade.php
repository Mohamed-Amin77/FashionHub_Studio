<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <title>Nieuw contactformulier</title>
  <style>
    /* keep email markup simple for wide client support */
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#ffffff;color:#111;margin:0;padding:20px}
    .card{max-width:640px;margin:0 auto;border:1px solid #e5e7eb;border-radius:10px;padding:16px}
    h2{margin:0 0 12px 0}
    .row{margin:6px 0}
    .label{font-weight:700}
    .box{margin-top:10px;padding:12px;background:#f9fafb;border-radius:8px;white-space:pre-wrap}
  </style>
</head>
<body>
  <div class="card">
    <h2>Nieuw contactformulier verzonden</h2>

    <p class="row"><span class="label">Naam:</span> {{ $data['name'] ?? '' }}</p>
    <p class="row"><span class="label">E-mail:</span> {{ $data['email'] ?? '' }}</p>

    @isset($data['subject'])
      <p class="row"><span class="label">Onderwerp:</span> {{ $data['subject'] }}</p>
    @endisset

    <div class="box">{!! nl2br(e($data['message'] ?? '')) !!}</div>
  </div>
</body>
</html>
