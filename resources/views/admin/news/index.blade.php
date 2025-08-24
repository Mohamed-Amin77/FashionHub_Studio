@extends('layouts.app')

@section('title', trim($__env->yieldContent('title', 'Admin – FashionHub Studio.')))

@section('content')
  <div class="container" style="display:grid; grid-template-columns: 260px 1fr; gap:24px; align-items:start">
      <section>
      @yield('content')
    </section>
  </div>
@endsection