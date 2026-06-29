@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100">

<!-- HEADER -->
<header class="bg-blue-600 text-white p-4 sticky top-0 z-50">
    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold">Products</h1>

        <a href="{{ route('dashboard') }}" class="hover:underline">
            Dashboard
        </a>
    </div>
</header>

<!-- PRODUCTS -->
<div class="p-4 grid grid-cols-2 md:grid-cols-4 gap-4">

@foreach($products as $product)

    <div class="bg-white p-3 rounded shadow hover:scale-105 transition">

        <img src="{{ asset('products/'.$product->image) }}"
             class="h-40 w-full object-contain">

        <h2 class="font-bold mt-2">
            {{ $product->name }}
        </h2>

        <p class="text-green-600">
            Rs {{ $product->price }}
        </p>

        <a href="{{ route('product.show', $product->id) }}"
           class="block mt-2 bg-blue-500 text-white text-center p-2 rounded">
            View Details
        </a>

    </div>

@endforeach

</div>

</div>

@endsection