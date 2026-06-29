<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Panel</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR (FIXED) -->
    <aside class="w-64 bg-blue-700 text-white fixed h-screen flex flex-col">

        <!-- TOP -->
        <div class="p-6 border-b border-slate-800">
            <h1 class="text-2xl font-bold">
                🛒  ShopX
            </h1>

            <p class="text-sm text-gray-400 mt-1">
                Welcome {{ auth()->user()->name }}
            </p>
        </div>

        <!-- MENU -->
        <nav class="p-4 space-y-2 flex-1 overflow-y-auto">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
                📊 Dashboard
            </a>

            <a href="{{ route('admin.products') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
                📦 Add Products
            </a>

            <a href="{{ route('admin.orders') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
                🧾 Orders
            </a>

        </nav>

        <!-- BOTTOM -->
        <div class="p-4 border-t border-slate-800">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="w-full bg-red-600 hover:bg-red-700 py-2 rounded-lg transition">
                    Logout
                </button>

            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT (SHIFTED RIGHT) -->
    <main class="flex-1 ml-64">

        <!-- TOP BAR -->
        <header class="bg-white shadow px-8 py-5 flex justify-between items-center sticky top-0 z-50">

            <h2 class="text-2xl font-bold">
                Admin Dashboard
            </h2>

            <div class="text-gray-600">
                {{ auth()->user()->email }}
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <section class="p-8">

            @yield('content')

        </section>

    </main>

</div>

</body>
</html>