@extends('layouts.app')

@section('title', 'Wachtwoord vergeten – FashionHub Studio.')

@section('content')
  <section class="section" style="max-width:420px; margin:28px auto;">
    <h1 style="margin:0 0 12px; font-weight:800;">Wachtwoord vergeten</h1>
    <p class="muted" style="margin:0 0 16px;">Vul je e-mail in en we sturen je een reset-link.</p>

    @if (session('status'))
      <div style="background:#0f1a13; border:1px solid #1b3f2a; color:#b7e4c7; padding:12px; border-radius:12px; margin-bottom:12px">
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div style="background:#1a1212; border:1px solid #4a2323; color:#f2b8b5; padding:12px; border-radius:12px; margin-bottom:12px">
        <ul style="margin:0; padding-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="stack" style="flex-direction:column; gap:12px;">
      @csrf

      <div>
        <label for="email" class="muted" style="display:block; margin-bottom:6px;">E-mailadres</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="field">
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Verstuur reset-link</button>

      <p class="muted" style="text-align:center; margin-top:4px;">
        <a class="menu-link" href="{{ route('login') }}" style="padding:0; border-radius:0;">← Terug naar inloggen</a>
      </p>
    </form>
  </section>
@endsection
