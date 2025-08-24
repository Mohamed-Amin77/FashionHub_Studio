@extends('layouts.app')

@section('title', 'Inloggen – FashionHub Studio.')

@section('content')
  <section class="section" style="max-width:420px; margin:28px auto;">
    <h1 style="margin:0 0 12px; font-weight:800;">Inloggen</h1>
    <p class="muted" style="margin:0 0 16px;">Welkom terug! Log in om verder te gaan.</p>

    @if ($errors->any())
      <div style="background:#1a1212; border:1px solid #4a2323; color:#f2b8b5; padding:12px; border-radius:12px; margin-bottom:12px">
        <ul style="margin:0; padding-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="stack" style="flex-direction:column; gap:12px;">
      @csrf

      <div>
        <label for="email" class="muted" style="display:block; margin-bottom:6px;">E-mailadres</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="field">
      </div>

      <div>
        <label for="password" class="muted" style="display:block; margin-bottom:6px;">Wachtwoord</label>
        <input id="password" type="password" name="password" required class="field">
      </div>

      <div class="stack" style="justify-content:space-between; align-items:center; margin-top:4px;">
        <label class="muted" style="font-size:.95rem;">
          <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Onthoud mij
        </label>
        @if (Route::has('password.request'))
          <a class="menu-link" href="{{ route('password.request') }}" style="padding:0; border-radius:0;">Wachtwoord vergeten?</a>
        @endif
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Inloggen</button>

      <p class="muted" style="text-align:center; margin-top:4px;">
        Nog geen account?
        <a class="menu-link" href="{{ route('register') }}" style="padding:0; border-radius:0;">Registreer hier</a>
      </p>
    </form>
  </section>
@endsection
