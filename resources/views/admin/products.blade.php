@extends('admin.layout')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- PAGE HEADER -->
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                ➕ Add Product
            </h1>
            <p class="text-gray-500">
                Create a new product for your store
            </p>
        </div>

    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">

            @csrf

            <!-- LEFT SIDE -->
            <div class="md:col-span-2 space-y-6">

                <!-- PRODUCT NAME -->
                <div>
                    <label class="text-sm font-semibold text-gray-600">Product Name</label>
                    <input type="text"
                           name="name"
                           class="w-full mt-2 border rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                           placeholder="iPhone 15 Pro Max">
                </div>

                <!-- DETAILS -->
                <div>
                    <label class="text-sm font-semibold text-gray-600">Description</label>
                    <textarea name="details"
                              rows="6"
                              class="w-full mt-2 border rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                              placeholder="Write product details..."></textarea>
                </div>

                <!-- IMAGE -->
                <div>
                    <label class="text-sm font-semibold text-gray-600">Product Image</label>
                    <input type="file"
                           name="image"
                           class="w-full mt-2 border rounded-xl p-3 bg-gray-50">
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="space-y-6">

                <!-- CATEGORY -->
                <div class="bg-gray-50 p-4 rounded-xl">
                    <label class="text-sm font-semibold text-gray-600">Category</label>

                    <select name="category_id"
                            class="w-full mt-2 border rounded-xl p-3">

                        <option>Select Category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- PRICE -->
                <div class="bg-gray-50 p-4 rounded-xl">
                    <label class="text-sm font-semibold text-gray-600">Price</label>

                    <input type="number"
                           name="price"
                           class="w-full mt-2 border rounded-xl p-3"
                           placeholder="25000">
                </div>

                <!-- ACTION BUTTONS -->
                <div class="space-y-3">

                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition">
                        💾 Save Product
                    </button>

                    <a href="{{ route('admin.products') }}"
                       class="block text-center w-full bg-gray-200 hover:bg-gray-300 py-3 rounded-xl font-semibold">
                        Cancel
                    </a>

                </div>

            </div>

        </form>

    </div>
</div>

@endsection