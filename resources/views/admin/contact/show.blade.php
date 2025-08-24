@extends('admin.layout')

@section('title', 'Bericht bekijken – Admin Panel')

@section('content')
  <section class="section" style="margin-top:12px">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:8px">
      <h1 style="margin:0">Bericht van {{ $message->name }}</h1>

      <form method="POST" action="{{ route('admin.contact.destroy', $message->id) }}"
            onsubmit="return confirm('Weet je zeker dat je dit bericht wilt verwijderen?')">
        @csrf @method('DELETE')
        <button class="btn btn-ghost" type="submit">Verwijder</button>
      </form>
    </div>

    <div class="stack" style="gap:16px; flex-direction:column; align-items:stretch">
      <div class="card" style="width:100%">
        <div class="card-body">
          <p class="muted" style="margin:.2rem 0"><strong>Naam:</strong> {{ $message->name }}</p>
          <p class="muted" style="margin:.2rem 0">
            <strong>E-mail:</strong>
            <a href="mailto:{{ $message->email }}" class="link">{{ $message->email }}</a>
          </p>
          <p class="muted" style="margin:.2rem 0"><strong>Onderwerp:</strong> {{ $message->subject }}</p>
        </div>
      </div>

      <article class="card" style="width:100%">
        <div class="card-body">
          <h3 style="margin:0 0 .5rem 0">Bericht</h3>
          <p style="white-space:pre-wrap; margin:0">{{ $message->message }}</p>
        </div>
      </article>

      <div class="stack" style="justify-content:space-between">
        <a class="btn btn-muted" href="{{ route('admin.contact.index') }}">← Terug naar inbox</a>
      </div>
    </div>
  </section>
@endsection
