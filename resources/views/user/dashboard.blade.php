@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50">

    <!-- Hero -->
    <section class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-6 py-14">
            <h1 class="text-4xl font-bold">Discover Amazing Products</h1>
            <p class="mt-3 text-blue-100">Premium quality products with modern shopping experience.</p>
        </div>
    </section>

    <!-- Products -->
    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            @foreach($products as $product)

            <div class="bg-white rounded-2xl shadow hover:shadow-xl transition duration-300 overflow-hidden hover:-translate-y-1">

                <div class="relative bg-gray-100 h-52 flex items-center justify-center">
                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs px-3 py-1 rounded-full">
                        -20%
                    </span>

                    <img src="{{ asset('products/'.$product->image) }}"
                        class="h-32 object-contain hover:scale-105 transition duration-300">
                </div>

                <div class="p-4">

                    <h2 class="font-bold text-gray-800 line-clamp-1">
                        {{ $product->name }}
                    </h2>

                    <div class="text-yellow-400 mt-2">
                        ★★★★★
                    </div>

                    <div class="mt-3 flex items-center gap-2">
                        <span class="text-xl font-bold text-green-600">
                            Rs {{ number_format($product->price) }}
                        </span>

                        <span class="text-gray-400 line-through text-sm">
                            Rs {{ number_format($product->price + 1000) }}
                        </span>
                    </div>

                    <a href="{{ route('product.show',$product->id) }}"
                        class="block mt-4 bg-blue-600 text-white text-center py-2.5 rounded-xl hover:bg-blue-700 transition">
                        View Details
                    </a>

                </div>

            </div>

            @endforeach

        </div>
    </section>

    <!-- Features -->
    <section class="max-w-7xl mx-auto px-6 pb-12">
        <div class="grid md:grid-cols-4 gap-6">

            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <div class="text-4xl">🚚</div>
                <h3 class="font-bold mt-3">Free Shipping</h3>
                <p class="text-gray-500 text-sm mt-2">On all orders above Rs 3000.</p>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <div class="text-4xl">🔒</div>
                <h3 class="font-bold mt-3">Secure Payment</h3>
                <p class="text-gray-500 text-sm mt-2">100% safe checkout.</p>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <div class="text-4xl">↩️</div>
                <h3 class="font-bold mt-3">Easy Returns</h3>
                <p class="text-gray-500 text-sm mt-2">7 day return policy.</p>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <div class="text-4xl">💬</div>
                <h3 class="font-bold mt-3">24/7 Support</h3>
                <p class="text-gray-500 text-sm mt-2">Always here to help.</p>
            </div>

        </div>
    </section>

    <!-- Banner -->
    <section class="max-w-7xl mx-auto px-6 pb-12">
        <div class="rounded-3xl bg-gradient-to-r from-purple-600 to-blue-600 text-white p-10 flex flex-col md:flex-row items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold">Summer Sale 50% OFF</h2>
                <p class="mt-2 text-blue-100">Grab your favourite products before the offer ends.</p>
            </div>

            <a href="#" class="mt-6 md:mt-0 bg-white text-blue-700 px-8 py-3 rounded-xl font-bold">
                Shop Now
            </a>
        </div>
    </section>

</div>

@endsection