@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 py-8">

    <div class="max-w-7xl mx-auto px-4">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Checkout
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT SIDE -->
            <div class="lg:col-span-2 space-y-6">

                <!-- PRODUCT CARD -->
                <div class="bg-white border rounded-xl shadow-sm p-5">

                    <div class="flex flex-col md:flex-row gap-5">

                        <img
                            src="{{ asset('products/'.$product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-40 h-40 object-contain border rounded-lg bg-white">

                        <div class="flex-1">

                            <h2 class="text-2xl font-bold text-gray-800">
                                {{ $product->name }}
                            </h2>

                            <p class="text-gray-500 mt-2">
                                {{ $product->details }}
                            </p>

                            <div class="mt-4">
                                <span class="text-3xl font-bold text-green-600">
                                    Rs {{ number_format($product->price) }}
                                </span>
                            </div>

                            <div class="flex items-center gap-4 mt-4">

                                <!-- QUANTITY -->
                                <div class="flex items-center border rounded-lg overflow-hidden">

                                    <button
                                        type="button"
                                        onclick="decreaseQty()"
                                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200">
                                        -
                                    </button>

                                    <input
                                        id="qty"
                                        type="number"
                                        name="quantity"
                                        value="1"
                                        min="1"
                                        class="w-14 text-center outline-none">

                                    <button
                                        type="button"
                                        onclick="increaseQty()"
                                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200">
                                        +
                                    </button>

                                </div>

                                <span class="text-green-600 font-medium">
                                    ✓ In Stock
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- DELIVERY INFORMATION -->
                <div class="bg-white border rounded-xl shadow-sm overflow-hidden">

                    <button
                        type="button"
                        onclick="toggleDelivery()"
                        class="w-full flex items-center justify-between p-4 font-semibold text-gray-800 hover:bg-gray-50">

                        <span>
                            Delivery Information
                        </span>

                        <span id="deliveryIcon" class="text-2xl">
                            +
                        </span>

                    </button>

                    <div id="deliveryContent" class="hidden border-t p-5">

                        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">

                            @csrf

                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <!-- NAME -->
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', auth()->user()->name) }}"
                                    placeholder="Enter your full name"
                                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:outline-none">

                            </div>

                            <!-- PHONE -->
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Mobile Number
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    placeholder="03XX XXXXXXX"
                                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:outline-none">

                            </div>

                            <!-- ADDRESS -->
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Delivery Address
                                </label>

                                <textarea
                                    name="address"
                                    rows="3"
                                    placeholder="House No, Street, City"
                                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:outline-none"></textarea>

                            </div>

                            <!-- HIDDEN QUANTITY -->
                            <input
                                type="hidden"
                                id="hiddenQty"
                                name="quantity"
                                value="1">

                            <!-- PAYMENT -->
                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Payment Method
                                </label>

                                <select
                                    name="payment_method"
                                    class="w-full border rounded-lg px-4 py-3">

                                    <option value="cod">
                                        Cash On Delivery
                                    </option>

                                    <option value="stripe">
                                        Card Payment
                                    </option>

                                </select>

                            </div>

                            <button
                                type="submit"
                                class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-semibold py-3 rounded-lg transition">

                                Place Order

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div>

                <div class="bg-white border rounded-xl shadow-sm p-6 sticky top-24">

                    <h3 class="font-bold text-xl mb-5">
                        Order Summary
                    </h3>

                    <div class="space-y-3 text-gray-700">

                        <div class="flex justify-between">

                            <span>Product Price</span>

                            <span>
                                Rs {{ number_format($product->price) }}
                            </span>

                        </div>

                        <div class="flex justify-between">

                            <span>Shipping</span>

                            <span class="text-green-600">
                                Free
                            </span>

                        </div>

                    </div>

                    <hr class="my-5">

                    <div class="flex justify-between items-center">

                        <span class="font-bold text-lg">
                            Total
                        </span>

                        <span class="font-bold text-2xl text-red-600">
                            Rs {{ number_format($product->price) }}
                        </span>

                    </div>

                    <div class="mt-5 space-y-2 text-sm text-gray-500">

                        <p>✓ Secure Checkout</p>
                        <p>✓ Fast Delivery</p>
                        <p>✓ Cash On Delivery Available</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function toggleDelivery() {

    const content = document.getElementById('deliveryContent');
    const icon = document.getElementById('deliveryIcon');

    content.classList.toggle('hidden');

    icon.innerText =
        content.classList.contains('hidden') ? '+' : '−';
}

function increaseQty() {

    let qty = document.getElementById('qty');
    let hiddenQty = document.getElementById('hiddenQty');

    qty.value = parseInt(qty.value) + 1;
    hiddenQty.value = qty.value;
}

function decreaseQty() {

    let qty = document.getElementById('qty');
    let hiddenQty = document.getElementById('hiddenQty');

    if (qty.value > 1) {
        qty.value = parseInt(qty.value) - 1;
        hiddenQty.value = qty.value;
    }
}

</script>

@endsection