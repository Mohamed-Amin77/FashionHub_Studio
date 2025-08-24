@extends('layouts.app')

@section('title', 'Product Catalog')

@section('content')
<section class="py-8 px-4">
    <h1 class="text-3xl font-bold text-center mb-8">Our Products</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($products as $product)
            <div class="bg-white border rounded-lg shadow-md overflow-hidden">
                <div class="h-48 bg-gray-100 flex items-center justify-center">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="object-cover h-full w-full">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif
                </div>
                <div class="p-4">
                    <h2 class="text-xl font-semibold mb-1">{{ $product->name }}</h2>

                    @if(!empty($product->category))
                        <p class="text-sm text-gray-500 mb-1">{{ $product->category }}</p>
                    @endif

                    <p class="text-gray-700 mb-3">€{{ number_format($product->price, 2) }}</p>

                    <a href="{{ route('products.show', $product->slug) }}"
                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        View Details
                    </a>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-gray-500">No products available.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</section>
@endsection
