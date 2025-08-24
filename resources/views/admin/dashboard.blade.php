@extends('admin.layout')
@section('title', 'Admin Dashboard – FashionHub Studio')

@section('content')
  <section class="section" style="margin-top:0">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h1 style="margin:0">Admin dashboard</h1>
      <span class="muted">Ingelogd als {{ auth()->user()->email }}</span>
    </div>

    <div class="grid grid-3">
      <article class="card">
        <div class="card-body">
          <strong style="display:block; margin-bottom:.25rem;">Totaal gebruikers</strong>
          <div style="font-size:2rem; font-weight:800; line-height:1">{{ $userCount }}</div>
          <div class="stack" style="justify-content:space-between; margin-top:.75rem">
            <span class="muted">Beheer accounts</span>
            <a class="btn btn-muted" href="{{ route('admin.users.index') }}">Openen →</a>
          </div>
        </div>
      </article>

      <article class="card">
        <div class="card-body">
          <strong style="display:block; margin-bottom:.25rem;">Openstaande FAQ’s</strong>
          <div style="font-size:2rem; font-weight:800; line-height:1">{{ $pendingFaqs }}</div>
          <div class="stack" style="justify-content:space-between; margin-top:.75rem">
            <span class="muted">Beantwoord vragen</span>
            <a class="btn btn-muted" href="{{ route('admin.faq.index') }}">Openen →</a>
          </div>
        </div>
      </article>

      <article class="card">
        <div class="card-body">
          <strong style="display:block; margin-bottom:.25rem;">Contactberichten</strong>
          <div style="font-size:2rem; font-weight:800; line-height:1">{{ $contactCount }}</div>
          <div class="stack" style="justify-content:space-between; margin-top:.75rem">
            <span class="muted">Inbox</span>
            <a class="btn btn-muted" href="{{ route('admin.contact.index') }}">Openen →</a>
          </div>
        </div>
      </article>

      <article class="card">
        <div class="card-body">
          <strong style="display:block; margin-bottom:.25rem;">Totaal bestellingen</strong>
          <div style="font-size:2rem; font-weight:800; line-height:1">{{ $orderCount }}</div>
          <div class="stack" style="justify-content:space-between; margin-top:.75rem">
            <span class="muted">Overzicht</span>
            <a class="btn btn-muted" href="{{ route('admin.orders.index') }}">Openen →</a>
          </div>
        </div>
      </article>

      <article class="card">
        <div class="card-body">
          <strong style="display:block; margin-bottom:.25rem;">Nieuwsbeheer</strong>
          <p class="muted" style="margin:.25rem 0">Publiceer of bewerk nieuwsitems.</p>
          <div class="stack" style="justify-content:flex-end; margin-top:.5rem">
            <a class="btn btn-muted" href="{{ route('admin.news.index') }}">Naar nieuws →</a>
          </div>
        </div>
      </article>

      <article class="card">
        <div class="card-body">
          <strong style="display:block; margin-bottom:.25rem;">Productbeheer</strong>
          <p class="muted" style="margin:.25rem 0">Beheer producten en prijzen.</p>
          <div class="stack" style="justify-content:flex-end; margin-top:.5rem">
            <a class="btn btn-muted" href="{{ route('admin.products.index') }}">Naar producten →</a>
          </div>
        </div>
      </article>
    </div>
  </section>
@endsection
