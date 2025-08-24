@extends('layouts.app')

@section('title', 'Contact – FashionHub Studio.')

@section('content')
  <section class="section" style="max-width:720px; margin-inline:auto">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h1 style="margin:0">Contacteer ons</h1>
    </div>

    @if(session('success'))
      <div style="background:#0f1a13; border:1px solid #1b3f2a; color:#0f5132; padding:12px; border-radius:12px; margin-bottom:12px">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('contact.submit') }}" method="POST" style="display:grid; gap:12px">
      @csrf

      <div>
        <label for="name" style="display:block; font-weight:600; margin-bottom:.35rem">Naam</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required class="field">
        <x-error field="name" />
      </div>

      <div>
        <label for="email" style="display:block; font-weight:600; margin-bottom:.35rem">E-mailadres</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="field">
        <x-error field="email" />
      </div>

      <div>
        <label for="subject" style="display:block; font-weight:600; margin-bottom:.35rem">Onderwerp</label>
        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="field">
        <x-error field="subject" />
      </div>

      <div>
        <label for="message" style="display:block; font-weight:600; margin-bottom:.35rem">Bericht</label>
        <textarea id="message" name="message" rows="6" required class="field">{{ old('message') }}</textarea>
        <x-error field="message" />
      </div>

      <div class="stack" style="justify-content:flex-end; margin-top:4px">
        <button class="btn btn-primary" type="submit">Verstuur bericht</button>
      </div>
    </form>
  </section>
@endsection
