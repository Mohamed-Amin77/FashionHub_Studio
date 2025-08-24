@extends('layouts.app')

@section('title', 'Contact – FashionHub Studio.')

@section('content')
<section class="section" style="max-width:720px; margin:0 auto;">
  <h1 style="margin:0 0 12px 0">Contacteer ons</h1>

  @if(session('success'))
    <div style="background:#0f1a13; border:1px solid #1b3f2a; color:#b7f7cc; padding:12px; border-radius:12px; margin:10px 0;">
      {{ session('success') }}
    </div>
  @endif

  @if ($errors->any())
    <div style="background:#1a1212; border:1px solid #4a2323; color:#ffb4b4; padding:12px; border-radius:12px; margin:10px 0;">
      <ul style="margin:0; padding-left:1.1rem;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('contact.submit') }}" method="POST" class="stack" style="flex-direction:column; align-items:stretch">
    @csrf

    <div>
      <label for="name" class="muted" style="display:block; margin:0 0 6px">Naam</label>
      <input id="name" name="name" type="text" value="{{ old('name') }}" required class="field">
      <x-error field="name" />
    </div>

    <div>
      <label for="email" class="muted" style="display:block; margin:0 0 6px">E-mail</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required class="field">
      <x-error field="email" />
    </div>

    <div>
      <label for="subject" class="muted" style="display:block; margin:0 0 6px">Onderwerp</label>
      <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="field">
      <x-error field="subject" />
    </div>

    <div>
      <label for="message" class="muted" style="display:block; margin:0 0 6px">Bericht</label>
      <textarea id="message" name="message" rows="6" required class="field">{{ old('message') }}</textarea>
      <x-error field="message" />
    </div>

    <div class="stack" style="justify-content:flex-end">
      <button class="btn btn-primary" type="submit">Verstuur bericht</button>
    </div>
  </form>
</section>
@endsection
