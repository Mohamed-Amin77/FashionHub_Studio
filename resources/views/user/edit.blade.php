@extends('layouts.app')
@section('title', 'Profiel bewerken – FashionHub Studio')

@section('content')
  <section class="section" style="max-width:820px; margin:0 auto">
    <h1 style="margin:0 0 12px 0">Profiel bewerken</h1>

    <form method="POST" action="{{ route('user.update') }}" enctype="multipart/form-data"
          class="stack" style="flex-direction:column; align-items:stretch">
      @csrf
      @method('PUT')

      <div>
        <label for="name" class="muted" style="display:block; margin:0 0 6px">Naam</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="field">
        <x-error field="name" />
      </div>

      <div>
        <label for="username" class="muted" style="display:block; margin:0 0 6px">Gebruikersnaam</label>
        <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" class="field">
        <x-error field="username" />
      </div>

      <div>
        <label for="email" class="muted" style="display:block; margin:0 0 6px">E-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="field">
        <x-error field="email" />
      </div>

      <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px">
        <div>
          <label for="birthday" class="muted" style="display:block; margin:0 0 6px">Geboortedatum</label>
          <input id="birthday" name="birthday" type="date" value="{{ old('birthday', $user->birthday) }}" class="field">
          <x-error field="birthday" />
        </div>

        <div>
          <label for="profile_picture" class="muted" style="display:block; margin:0 0 6px">Profielfoto</label>
          <input id="profile_picture" name="profile_picture" type="file" accept="image/*" class="field">
          <x-error field="profile_picture" />
        </div>
      </div>

      <div>
        <label for="about" class="muted" style="display:block; margin:0 0 6px">Over mij</label>
        <textarea id="about" name="about" rows="4" class="field">{{ old('about', $user->about) }}</textarea>
        <x-error field="about" />
      </div>

      <div class="stack" style="justify-content:flex-end; gap:.5rem; margin-top:4px">
        <a class="btn btn-muted" href="{{ route('user.dashboard') }}">Annuleren</a>
        <button type="submit" class="btn btn-primary">Opslaan</button>
      </div>
    </form>
  </section>
@endsection
