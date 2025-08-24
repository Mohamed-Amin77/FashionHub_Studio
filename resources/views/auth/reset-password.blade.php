@extends('layouts.app')

@section('title', 'Wachtwoord opnieuw instellen – FashionHub Studio.')

@section('content')
  <section class="section" style="max-width:420px; margin:28px auto;">
    <h1 style="margin:0 0 12px; font-weight:800;">Nieuw wachtwoord instellen</h1>

    @if ($errors->any())
      <div style="background:#1a1212; border:1px solid #4a2323; color:#f2b8b5; padding:12px; border-radius:12px; margin-bottom:12px">
        <ul style="margin:0; padding-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="stack" style="flex-direction:column; gap:12px;">
      @csrf
      <input type="hidden" name="token" value="{{ request()->route('token') }}">

      <div>
        <label for="email" class="muted" style="display:block; margin-bottom:6px;">E-mailadres</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="field">
        <x-error field="email" />
      </div>

      <div>
        <label for="password" class="muted" style="display:block; margin-bottom:6px;">Nieuw wachtwoord</label>
        <input id="password" name="password" type="password" required class="field">
        <x-error field="password" />
      </div>

      <div>
        <label for="password_confirmation" class="muted" style="display:block; margin-bottom:6px;">Bevestig wachtwoord</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required class="field">
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Opslaan</button>

      <p class="muted" style="text-align:center; margin-top:4px;">
        <a class="menu-link" href="{{ route('login') }}" style="padding:0; border-radius:0;">← Terug naar inloggen</a>
      </p>
    </form>
  </section>
@endsection
