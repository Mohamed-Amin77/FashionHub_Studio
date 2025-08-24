@extends('admin.layout')
@section('title', 'Gebruikersbeheer – Admin Panel')

@section('content')
  <div class="section" style="margin-bottom:16px">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
      <div>
        <h1 style="margin:0; font-weight:800;">Gebruikersbeheer</h1>
        <p class="muted" style="margin:.25rem 0 0 0">Overzicht van alle gebruikers.</p>
      </div>

      <a href="{{ route('admin.users.create') }}" class="btn"
         style="background:linear-gradient(180deg, #6a78f5, #505ee0); color:#fff; text-decoration:none;">
        + Nieuwe gebruiker
      </a>
    </div>
  </div>

  <div class="section">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Foto</th>
          <th>Naam</th>
          <th>Gebruikersnaam</th>
          <th>E-mail</th>
          <th style="text-align:center;">Admin?</th>
          <th>Acties</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $user)
          <tr>
            <td>{{ $user->id }}</td>
            <td>
              @if($user->profile_picture)
                <img src="{{ asset('storage/'.$user->profile_picture) }}" alt="Foto {{ $user->name }}"
                     style="width:40px; height:40px; object-fit:cover; border-radius:50%;">
              @else
                <div style="width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,.08)"></div>
              @endif
            </td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->username }}</td>
            <td>{{ $user->email }}</td>
            <td style="text-align:center">
              @if($user->id === 1)
                Ja
              @else
                <form method="POST"
                      action="{{ $user->is_admin ? route('admin.users.demote', $user) : route('admin.users.promote', $user) }}"
                      style="display:inline;">
                  @csrf
                  <input type="checkbox" onchange="this.form.submit()" {{ $user->is_admin ? 'checked' : '' }}>
                </form>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.users.edit', $user) }}" class="link">Bewerk</a>
              @if($user->id !== 1)
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline;">
                  @csrf @method('DELETE')
                  <button class="btn btn-danger" type="submit"
                          onclick="return confirm('Gebruiker verwijderen?')">Verwijder</button>
                </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div style="margin-top:12px; text-align:center;">
      {{ $users->links() }}
    </div>
  </div>
@endsection
