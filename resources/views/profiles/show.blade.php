@extends('admin.layout')
@section('title', 'Product Details – Admin Panel')

@section('content')
<main style="padding:2rem;">
  <h1 style="color:#8B0000;"> Product: {{ $product->name }}</h1>

  <p><strong>Prijs:</strong> &euro;{{ number_format($product->price, 2, ',', '.') }}</p>
  @if($product->image)
    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="width:300px; height:auto; margin-top:1rem;">
  @endif
</main>
@endsection
