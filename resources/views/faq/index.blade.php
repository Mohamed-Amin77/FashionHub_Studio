@extends('layouts.app')

@section('title', 'Veelgestelde vragen')

@section('content')
  <section class="section">
    <h1 style="margin:0 0 12px 0">Veelgestelde vragen</h1>
    <p class="muted" style="margin:0 0 16px 0">Vind snel een antwoord per categorie.</p>

    <div class="stack" style="gap:16px; flex-direction:column; align-items:stretch">
      @forelse ($faqCategories as $category)
        <article class="card" style="width:100%">
          <div class="card-body">
            <h3 style="margin:0 0 10px 0">{{ $category->name }}</h3>

            @if($category->faqs->isEmpty())
              <p class="muted" style="margin:0">Nog geen vragen in deze categorie.</p>
            @else
              <ul style="margin:0; padding-left:1.2rem; list-style:disc">
                @foreach ($category->faqs as $faq)
                  <li style="margin:.35rem 0">
                    <strong>{{ $faq->question }}</strong><br>
                    <span class="muted">{{ $faq->answer }}</span>
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        </article>
      @empty
        <p class="muted">Er zijn nog geen FAQ-categorieën.</p>
      @endforelse
    </div>
  </section>
@endsection
