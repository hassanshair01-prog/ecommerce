<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

    <h1 class="text-2xl font-bold mb-4">INVOICE</h1>

    <p><b>Order ID:</b> {{ $order->id }}</p>
    <p><b>Name:</b> {{ $order->name }}</p>
    <p><b>Phone:</b> {{ $order->phone }}</p>
    <p><b>Product:</b> {{ $order->product_name }}</p>
    <p><b>Price:</b> Rs {{ $order->price }}</p>
    <p><b>Quantity:</b> {{ $order->quantity }}</p>
    <p><b>Total:</b> Rs {{ $order->total }}</p>
    <p><b>Status:</b> {{ $order->status }}</p>
    <p><b>Payment:</b> {{ $order->payment_status }}</p>

    <hr class="my-4">

    <button onclick="window.print()"
            class="bg-blue-500 text-white px-4 py-2 rounded">
        Print Invoice
    </button>

</div>

</body>
</html>