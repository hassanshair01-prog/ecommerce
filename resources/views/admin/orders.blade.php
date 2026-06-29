@extends('admin.layout')

@section('content')

<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                📦 Orders Management
            </h1>

            <p class="text-gray-500 mt-1">
                Manage customer orders
            </p>
        </div>

        <div class="bg-blue-600 text-white px-5 py-2 rounded-lg">
            Total Orders : {{ $orders->count() }}
        </div>

    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full bg-white">

            <thead>

                <tr class="bg-gray-100 border-b">

                    <th class="p-4 text-left">#</th>

                    <th class="p-4 text-left">
                        Customer
                    </th>

                    <th class="p-4 text-left">
                        Product
                    </th>

                    <th class="p-4 text-left">
                        Qty
                    </th>

                    <th class="p-4 text-left">
                        Total
                    </th>

                    <th class="p-4 text-left">
                        Payment
                    </th>

                    <th class="p-4 text-left">
                        Status
                    </th>

                    <th class="p-4 text-center">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($orders as $order)

                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- ID -->
                    <td class="p-4 font-bold">
                        #{{ $order->id }}
                    </td>

                    <!-- CUSTOMER -->
                    <td class="p-4">

                        <h3 class="font-semibold">
                            {{ $order->name }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $order->phone }}
                        </p>

                        <p class="text-xs text-gray-400">
                            {{ $order->address }}
                        </p>

                    </td>

                    <!-- PRODUCT -->
                    <td class="p-4">

                        <div class="flex items-center gap-3">

                            <img src="{{ asset('products/'.$order->product_image) }}"
                                 class="w-16 h-16 rounded-lg border object-cover">

                            <div>

                                <p class="font-semibold">
                                    {{ $order->product_name }}
                                </p>

                            </div>

                        </div>

                    </td>

                    <!-- QUANTITY -->
                    <td class="p-4">
                        {{ $order->quantity }}
                    </td>

                    <!-- TOTAL -->
                    <td class="p-4 font-bold text-green-600">

                        Rs {{ number_format($order->total ?? ($order->price * $order->quantity)) }}

                    </td>

                    <!-- PAYMENT -->
                    <td class="p-4">

                        @if($order->payment_status=="paid")

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Paid
                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Unpaid
                            </span>

                        @endif

                    </td>

                    <!-- STATUS -->
                    <td class="p-4">

                        @if($order->status=="pending")

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Pending
                            </span>

                        @elseif($order->status=="processing")

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                Processing
                            </span>

                        @elseif($order->status=="shipped")

                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">
                                Shipped
                            </span>

                        @elseif($order->status=="delivered")

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Delivered
                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Cancelled
                            </span>

                        @endif

                    </td>

                    <!-- ACTION -->
                    <td class="p-4">

                        <form action="{{ route('admin.orders.status',$order->id) }}"
                              method="POST"
                              class="flex gap-2">

                            @csrf

                            <select name="status"
                                    class="border rounded-lg px-2 py-2">

                                <option value="pending"
                                {{ $order->status=='pending'?'selected':'' }}>
                                    Pending
                                </option>

                                <option value="processing"
                                {{ $order->status=='processing'?'selected':'' }}>
                                    Processing
                                </option>

                                <option value="shipped"
                                {{ $order->status=='shipped'?'selected':'' }}>
                                    Shipped
                                </option>

                                <option value="delivered"
                                {{ $order->status=='delivered'?'selected':'' }}>
                                    Delivered
                                </option>

                                <option value="cancelled"
                                {{ $order->status=='cancelled'?'selected':'' }}>
                                    Cancelled
                                </option>

                            </select>

                            <button
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-lg">

                                Save

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center py-10 text-gray-500">

                        No Orders Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection