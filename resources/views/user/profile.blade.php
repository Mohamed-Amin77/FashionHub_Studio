@extends('layouts.app')
@section('title', 'Mijn profiel – FashionHub Studio')

@section('content')
  <section class="section" style="max-width:720px; margin:0 auto">
    <h1 style="margin:0 0 12px 0">Mijn profiel</h1>

    <div class="stack" style="align-items:flex-start">
      @if(auth()->user()->profile_picture)
        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profielfoto"
             style="width:112px; height:112px; border-radius:50%; object-fit:cover; border:1px solid rgba(255,255,255,.08)">
      @else
        <div class="card" style="width:112px; height:112px; border-radius:50%; display:grid; place-items:center">Geen foto</div>
      @endif

      <div class="grid" style="grid-template-columns:1fr 1fr; gap:12px; flex:1">
        <div class="section" style="padding:12px">
          <div class="muted" style="font-size:.85rem">Naam</div>
          <strong>{{ auth()->user()->name }}</strong>
        </div>
        <div class="section" style="padding:12px">
          <div class="muted" style="font-size:.85rem">Gebruikersnaam</div>
          <strong>{{ auth()->user()->username }}</strong>
        </div>
        <div class="section" style="padding:12px">
          <div class="muted" style="font-size:.85rem">E-mail</div>
          <strong>{{ auth()->user()->email }}</strong>
        </div>
        <div class="section" style="padding:12px">
          <div class="muted" style="font-size:.85rem">Geboortedatum</div>
          <strong>
            {{ auth()->user()->birthday ? \Illuminate\Support\Carbon::parse(auth()->user()->birthday)->format('d-m-Y') : 'Niet opgegeven' }}
          </strong>
        </div>
      </div>
    </div>

    <div style="margin-top:12px">
      <div class="muted" style="margin-bottom:6px">Over mij</div>
      <div class="card" style="padding:12px">{{ auth()->user()->about ?: 'Geen extra info' }}</div>
    </div>

    <div class="stack" style="justify-content:flex-end; margin-top:16px">
      <a class="btn btn-primary" href="{{ route('user.edit') }}">Profiel bewerken</a>
    </div>
  </section>
@endsection
