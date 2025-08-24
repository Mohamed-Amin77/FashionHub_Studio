@extends('layouts.app')

@section('title', $newsItem->title)

@section('content')
  <section class="section">
    <nav class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <a class="link" href="{{ route('news.index') }}">← Terug naar overzicht</a>
      <small class="muted">{{ optional($newsItem->published_at)->format('d-m-Y') }}</small>
    </nav>

    <article class="card">
      <div class="card-body">
        <h1 style="margin:0 0 8px 0">{{ $newsItem->title }}</h1>
        <div class="muted" style="margin-bottom:12px">
          Gepubliceerd op {{ optional($newsItem->published_at)->format('d-m-Y') }}
        </div>

        @if(!empty($newsItem->body))
          {!! $newsItem->body !!}
        @elseif(!empty($newsItem->content))
          {!! nl2br(e($newsItem->content)) !!}
        @else
          <p class="muted">Dit item heeft nog geen inhoud.</p>
        @endif
      </div>
    </article>

    <div class="stack" style="justify-content:flex-start; margin-top:12px">
      <a class="btn btn-ghost" href="{{ route('news.index') }}">Alle nieuwsitems</a>
    </div>
  </section>
@endsection
