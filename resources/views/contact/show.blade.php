@extends('layouts.app')

@section('title', 'Contactbericht bekijken')

@section('content')
<section class="section" style="max-width:720px; margin:0 auto;">
  <h1 style="margin:0 0 12px 0">Contactbericht</h1>

  <div class="stack" style="flex-direction:column; align-items:stretch; gap:6px">
    <div><strong>Naam:</strong> {{ $message->name }}</div>
    <div><strong>E-mail:</strong> {{ $message->email }}</div>
    @if(!empty($message->subject))
      <div><strong>Onderwerp:</strong> {{ $message->subject }}</div>
    @endif
  </div>

  <div style="margin-top:12px">
    <p class="muted" style="margin:0 0 6px">Bericht</p>
    <div style="padding:12px; background:#1a1b21; border:1px solid rgba(255,255,255,.08); border-radius:12px;">
      <p style="white-space:pre-wrap; margin:0">{{ $message->message }}</p>
    </div>
  </div>

  <div class="stack" style="justify-content:flex-end; margin-top:16px">
    <a class="btn btn-muted" href="{{ route('home') }}">Terug naar home</a>
  </div>
</section>
@endsection
