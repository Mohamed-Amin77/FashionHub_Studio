@extends('layouts.app')

@section('title', 'Nieuws')

@section('content')
  <section class="section">
    <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
      <h1 style="margin:0">Alle nieuwsitems</h1>

      @auth
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.news.index') }}" class="btn btn-primary">
            Beheer nieuws
          </a>
        @endif
      @endauth
    </div>

    @if($newsItems->isEmpty())
      <p class="muted">Er zijn nog geen nieuwsitems.</p>
    @else
      <div class="stack" style="gap:12px; flex-direction:column; align-items:stretch">
        @foreach ($newsItems as $item)
          <article class="card" style="width:100%">
            <a href="{{ route('news.show', $item) }}" style="display:block; text-decoration:none; color:inherit">
              <div class="card-body">
                <strong style="display:block; margin:0 0 .35rem 0">{{ $item->title }}</strong>
                <p class="muted" style="margin:.25rem 0">
                  {{ \Illuminate\Support\Str::limit(strip_tags($item->body ?? $item->content ?? ''), 160) }}
                </p>
                <small class="muted">{{ optional($item->published_at)->format('d-m-Y') }}</small>
              </div>
            </a>
          </article>
        @endforeach
      </div>

      @if ($newsItems->hasPages())
        <nav class="stack" style="justify-content:center; gap:8px; margin-top:16px">
          @if ($newsItems->onFirstPage())
            <span class="btn btn-ghost" aria-disabled="true">Vorige</span>
          @else
            <a class="btn btn-ghost" href="{{ $newsItems->previousPageUrl() }}">Vorige</a>
          @endif

          <span class="muted" style="padding:.5rem .8rem; border:1px solid var(--line); border-radius:8px">
            Pagina {{ $newsItems->currentPage() }} / {{ $newsItems->lastPage() }}
          </span>

          @if ($newsItems->hasMorePages())
            <a class="btn btn-ghost" href="{{ $newsItems->nextPageUrl() }}">Volgende</a>
          @else
            <span class="btn btn-ghost" aria-disabled="true">Volgende</span>
          @endif
        </nav>
      @endif
    @endif
  </section>
@endsection
