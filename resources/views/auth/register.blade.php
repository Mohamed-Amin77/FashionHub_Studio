@extends('layouts.app')

@section('title', 'Registreren – FashionHub Studio.')

@section('content')
  <section class="section" style="max-width:520px; margin:28px auto;">
    <h1 style="margin:0 0 12px; font-weight:800;">Account aanmaken</h1>
    <p class="muted" style="margin:0 0 16px;">Maak je gratis account aan.</p>

    @if ($errors->any())
      <div style="background:#1a1212; border:1px solid #4a2323; color:#f2b8b5; padding:12px; border-radius:12px; margin-bottom:12px">
        <ul style="margin:0; padding-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="stack" style="flex-direction:column; gap:12px;">
      @csrf

      <div>
        <label for="name" class="muted" style="display:block; margin-bottom:6px;">Naam</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required class="field">
        <x-error field="name" />
      </div>

      <div>
        <label for="username" class="muted" style="display:block; margin-bottom:6px;">Gebruikersnaam</label>
        <input id="username" name="username" type="text" value="{{ old('username') }}" required class="field">
        <x-error field="username" />
      </div>

      <div>
        <label for="email" class="muted" style="display:block; margin-bottom:6px;">E-mailadres</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="field">
        <x-error field="email" />
      </div>

      <div class="stack" style="gap:12px">
        <div style="flex:1">
          <label for="password" class="muted" style="display:block; margin-bottom:6px;">Wachtwoord</label>
          <input id="password" name="password" type="password" required class="field">
          <x-error field="password" />
        </div>
        <div style="flex:1">
          <label for="password_confirmation" class="muted" style="display:block; margin-bottom:6px;">Herhaal wachtwoord</label>
          <input id="password_confirmation" name="password_confirmation" type="password" required class="field">
        </div>
      </div>

      <div>
        <label for="birthday" class="muted" style="display:block; margin-bottom:6px;">Geboortedatum</label>
        <input id="birthday" name="birthday" type="date" value="{{ old('birthday') }}" class="field">
        <x-error field="birthday" />
      </div>

      <div>
        <label for="profile_picture" class="muted" style="display:block; margin-bottom:6px;">Profielfoto</label>
        <input id="profile_picture" name="profile_picture" type="file" class="field">
        <x-error field="profile_picture" />
      </div>

      <div>
        <label for="about" class="muted" style="display:block; margin-bottom:6px;">Over mij</label>
        <textarea id="about" name="about" rows="4" class="field">{{ old('about') }}</textarea>
        <x-error field="about" />
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Registreren</button>

      <p class="muted" style="text-align:center; margin-top:4px;">
        Al een account?
        <a class="menu-link" href="{{ route('login') }}" style="padding:0; border-radius:0;">Log hier in</a>
      </p>
    </form>
  </section>
@endsection
