@extends('layouts.app')

@section('title', trim($__env->yieldContent('title', 'Admin – FashionHub Studio')))

@section('content')
  @yield('content')
@endsection
