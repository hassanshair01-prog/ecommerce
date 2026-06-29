@extends('admin.layout')

@section('content')

<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-8">

    <!-- HEADER -->
    <div class="mb-6 border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-800">
            ✏️ Edit Product
        </h1>
        <p class="text-gray-500">
            Update product details below
        </p>
    </div>

    <!-- FORM -->
    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5">

        @csrf
        @method('PUT')

        <!-- CATEGORY -->
        <div>
            <label class="block font-semibold mb-2">Category</label>

            <select name="category_id"
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- NAME -->
        <div>
            <label class="block font-semibold mb-2">Product Name</label>
            <input type="text"
                   name="name"
                   value="{{ $product->name }}"
                   class="w-full border rounded-lg p-3">
        </div>

        <!-- DETAILS -->
        <div>
            <label class="block font-semibold mb-2">Product Details</label>
            <textarea name="details"
                      rows="5"
                      class="w-full border rounded-lg p-3">{{ $product->details }}</textarea>
        </div>

        <!-- PRICE -->
        <div>
            <label class="block font-semibold mb-2">Price</label>
            <input type="number"
                   name="price"
                   value="{{ $product->price }}"
                   class="w-full border rounded-lg p-3">
        </div>

        <!-- CURRENT IMAGE -->
        <div>
            <label class="block font-semibold mb-2">Current Image</label>

            <img src="{{ asset('products/'.$product->image) }}"
                 class="h-32 border rounded mb-3">

            <input type="file"
                   name="image"
                   class="w-full border rounded-lg p-3">
        </div>

        <!-- BUTTONS -->
        <div class="flex gap-3">

            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                💾 Update Product
            </button>

            <a href="{{ route('admin.products') }}"
               class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection