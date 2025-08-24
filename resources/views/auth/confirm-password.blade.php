@extends('layouts.app')

@section('title', 'Bevestig wachtwoord – FashionHub Studio.')

@section('content')
  <section class="section" style="max-width:420px; margin:28px auto;">
    <h1 style="margin:0 0 12px; font-weight:800;">Bevestig je wachtwoord</h1>
    <p class="muted" style="margin:0 0 16px;">Dit is een beveiligd gedeelte. Bevestig je wachtwoord om door te gaan.</p>

    @if ($errors->any())
      <div style="background:#1a1212; border:1px solid #4a2323; color:#f2b8b5; padding:12px; border-radius:12px; margin-bottom:12px">
        <ul style="margin:0; padding-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}" class="stack" style="flex-direction:column; gap:12px;">
      @csrf

      <div>
        <label for="password" class="muted" style="display:block; margin-bottom:6px;">Wachtwoord</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" class="field">
      </div>

      <div>
        <button class="btn btn-primary" type="submit" style="width:100%; justify-content:center;">Bevestigen</button>
      </div>
    </form>
  </section>
@endsection
