@extends('admin.layout')
@section('title', 'Gebruiker bewerken – Admin Panel')

@section('content')
  <div class="section" style="max-width:760px; margin-inline:auto;">
    <h1 style="margin:0 0 12px 0; font-weight:800;">Gebruiker bewerken</h1>

    @if($errors->any())
      <div class="section" style="background:#1d1515; border-color:#3b2222; margin-bottom:12px;">
        <ul style="margin:0; padding-left:1.2rem;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" style="display:grid; gap:12px;">
      @csrf
      @method('PUT')

      <div>
        <label for="name">Naam</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="field" style="margin-top:6px;">
        <x-error field="name" />
      </div>

      <div>
        <label for="username">Gebruikersnaam</label>
        <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required class="field" style="margin-top:6px;">
        <x-error field="username" />
      </div>

      <div>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="field" style="margin-top:6px;">
        <x-error field="email" />
      </div>

      <div>
        <label for="profile_picture">Profielfoto (optioneel, overschrijft huidige)</label>
        <input id="profile_picture" name="profile_picture" type="file" class="field" style="margin-top:6px;">
        <x-error field="profile_picture" />
        @if($user->profile_picture)
          <div style="margin-top:8px;">
            <img src="{{ asset('storage/'.$user->profile_picture) }}" alt="Huidige foto" style="width:64px; height:64px; border-radius:50%; object-fit:cover;">
          </div>
        @endif
      </div>

      <label style="display:inline-flex; gap:.5rem; align-items:center; margin-top:4px;">
        <input type="checkbox" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
        Admin rechten
      </label>

      <div style="display:flex; gap:8px; margin-top:8px;">
        <button class="btn" type="submit"
                style="background:linear-gradient(180deg, #6a78f5, #505ee0); color:#fff;">
          Bijwerken
        </button>
        <a href="{{ route('admin.users.index') }}" class="btn" style="text-decoration:none;">Annuleren</a>
      </div>
    </form>
  </div>
@endsection
