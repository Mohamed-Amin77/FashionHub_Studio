@extends('admin.layout')
@section('title', 'Contact Inbox – Admin')

@section('content')
<section class="section" style="margin-top:12px">
  <div class="stack" style="justify-content:space-between; align-items:flex-end; margin-bottom:8px">
    <h1 style="margin:0">Inbox contactberichten</h1>
  </div>

  @if(session('success'))
    <div style="background:#0f1a13; border:1px solid #1b3f2a; color:#c3f3d4; padding:12px; border-radius:10px; margin:.5rem 0;">
      {{ session('success') }}
    </div>
  @endif

  @if($messages->isEmpty())
    <p class="muted" style="margin-top:.5rem"><em>Er zijn momenteel geen berichten.</em></p>
  @else
    <div style="overflow:auto; border:1px solid rgba(255,255,255,.08); border-radius:12px">
      <table style="width:100%; border-collapse:collapse;">
        <thead>
          <tr style="background:rgba(255,255,255,.04)">
            <th style="padding:.75rem; text-align:left;">Naam</th>
            <th style="padding:.75rem; text-align:left;">E-mail</th>
            <th style="padding:.75rem; text-align:left;">Onderwerp</th>
            <th style="padding:.75rem; text-align:left;">Acties</th>
          </tr>
        </thead>
        <tbody>
          @foreach($messages as $message)
            <tr style="border-top:1px solid rgba(255,255,255,.06)">
              <td style="padding:.75rem;">{{ $message->name }}</td>
              <td style="padding:.75rem;">{{ $message->email }}</td>
              <td style="padding:.75rem;">{{ $message->subject }}</td>
              <td style="padding:.75rem;">
                <a href="{{ route('admin.contact.show', $message->id) }}" class="link" style="margin-right:.75rem;">Bekijk</a>
                <form method="POST" action="{{ route('admin.contact.destroy', $message->id) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit"
                          onclick="return confirm('Weet je zeker dat je dit bericht wilt verwijderen?')"
                          class="btn btn-ghost" style="padding:.25rem .5rem; border-radius:8px; color:#ff6b6b">
                    Verwijder
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</section>
@endsection
