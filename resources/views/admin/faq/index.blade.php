@extends('admin.layout')
@section('title', 'FAQ Beheer – FashionHub Studio.')

@section('content')
<section class="section" style="margin-top:0">
  <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:12px">
    <h1 style="margin:0">FAQ Beheer</h1>
    <span class="muted">Categorieën, nieuwe vragen en beantwoorde vragen</span>
  </div>

  <article class="card" style="margin-bottom:16px; overflow:hidden">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:8px">
        <strong>Categorieën</strong>
        <a class="btn btn-muted" href="{{ route('admin.faq-categories.create') }}">+ Nieuwe categorie</a>
      </div>

      @if($categories->isEmpty())
        <p class="muted" style="margin:0">Geen categorieën gevonden.</p>
      @else
        <div style="overflow:auto">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:rgba(255,255,255,.04);">
                <th style="text-align:left; padding:10px 12px;">Naam</th>
                <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Acties</th>
              </tr>
            </thead>
            <tbody>
              @foreach($categories as $cat)
                <tr style="border-top:1px solid rgba(255,255,255,.06);">
                  <td style="padding:10px 12px;">{{ $cat->name }}</td>
                  <td style="padding:10px 12px;">
                    <div class="stack">
                      <a class="btn btn-muted" href="{{ route('admin.faq-categories.edit', $cat) }}">Bewerk</a>
                      <form method="POST" action="{{ route('admin.faq-categories.destroy', $cat) }}"
                            onsubmit="return confirm('Categorie \"{{ $cat->name }}\" verwijderen?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
                          Verwijder
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </article>

  <article class="card" style="margin-bottom:16px; overflow:hidden">
    <div class="card-body">
      <div class="stack" style="justify-content:space-between; align-items:center; margin-bottom:8px">
        <strong>Opgestuurde vragen (nog antwoord nodig)</strong>
        <a class="btn btn-muted" href="{{ route('admin.faq.create') }}">+ Nieuwe vraag</a>
      </div>

      @if($pendingFaqs->isEmpty())
        <p class="muted" style="margin:0">Geen nieuwe vragen.</p>
      @else
        <div style="overflow:auto">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:rgba(255,255,255,.04);">
                <th style="text-align:left; padding:10px 12px;">Categorie</th>
                <th style="text-align:left; padding:10px 12px;">Vraag</th>
                <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Acties</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pendingFaqs as $faq)
                <tr style="border-top:1px solid rgba(255,255,255,.06);">
                  <td style="padding:10px 12px;">{{ $faq->category->name ?? '-' }}</td>
                  <td style="padding:10px 12px;">
                    {{ \Illuminate\Support\Str::limit($faq->question, 120) }}
                  </td>
                  <td style="padding:10px 12px;">
                    <div class="stack">
                      <a class="btn btn-muted" href="{{ route('admin.faq.edit', $faq) }}">Beantwoorden</a>
                      <form method="POST" action="{{ route('admin.faq.destroy', $faq) }}"
                            onsubmit="return confirm('Vraag verwijderen?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
                          Verwijder
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </article>

  <article class="card" style="overflow:hidden">
    <div class="card-body">
      <strong style="display:block; margin-bottom:8px">Beantwoorde vragen</strong>

      @if($answeredFaqs->isEmpty())
        <p class="muted" style="margin:0">Nog geen beantwoorde vragen.</p>
      @else
        <div style="overflow:auto">
          <table style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:rgba(255,255,255,.04);">
                <th style="text-align:left; padding:10px 12px;">Categorie</th>
                <th style="text-align:left; padding:10px 12px;">Vraag</th>
                <th style="text-align:left; padding:10px 12px;">Antwoord</th>
                <th style="text-align:left; padding:10px 12px; white-space:nowrap;">Acties</th>
              </tr>
            </thead>
            <tbody>
              @foreach($answeredFaqs as $faq)
                <tr style="border-top:1px solid rgba(255,255,255,.06);">
                  <td style="padding:10px 12px;">{{ $faq->category->name ?? '-' }}</td>
                  <td style="padding:10px 12px;">{{ $faq->question }}</td>
                  <td style="padding:10px 12px; white-space:pre-wrap;">{{ $faq->answer }}</td>
                  <td style="padding:10px 12px;">
                    <div class="stack">
                      <a class="btn btn-muted" href="{{ route('admin.faq.edit', $faq) }}">Bewerk</a>
                      <form method="POST" action="{{ route('admin.faq.destroy', $faq) }}"
                            onsubmit="return confirm('Vraag verwijderen?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-ghost" style="border-color:rgba(255,255,255,.12);">
                          Verwijder
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </article>
</section>
@endsection
