@extends('admin.layout')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            📊 ShopX
        </h1>
        <p class="text-gray-500">
            Real-time store analytics
        </p>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
            <h2 class="text-gray-500">Products</h2>
            <p class="text-3xl font-bold text-blue-600">
                {{ $productsCount }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
            <h2 class="text-gray-500">Categories</h2>
            <p class="text-3xl font-bold text-indigo-600">
                {{ $categoriesCount }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
            <h2 class="text-gray-500">Orders</h2>
            <p class="text-3xl font-bold text-green-600">
                {{ $ordersCount }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
            <h2 class="text-gray-500">Revenue</h2>
            <p class="text-3xl font-bold text-purple-600">
                Rs {{ number_format($revenue) }}
            </p>
        </div>

    </div>

    <!-- PRODUCTS LIST -->
    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">🛍️ Latest Products</h2>

            <a href="{{ route('admin.products') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Add Product
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            @foreach($products as $product)

            <div class="border rounded-xl p-4 hover:shadow-lg transition">

                <!-- IMAGE -->
                <img src="{{ asset('products/'.$product->image) }}"
                     class="h-40 w-full object-contain">

                <!-- NAME -->
                <h3 class="font-bold mt-2">
                    {{ $product->name }}
                </h3>

                <p class="text-green-600 font-bold">
                    Rs {{ number_format($product->price) }}
                </p>

                <!-- ACTIONS -->
                <div class="flex gap-2 mt-3">

                    <a href="{{ route('admin.products.edit', $product->id) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.products.delete', $product->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="bg-red-500 text-white px-3 py-1 rounded text-sm">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>

@endsection