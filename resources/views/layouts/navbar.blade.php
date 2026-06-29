<header class="bg-white shadow-md sticky top-0 z-50 border-b">

    <div class="max-w-7xl mx-auto flex items-center justify-between p-4">

        <!-- LOGO -->
        <a href="{{ route('dashboard') }}"
           class="text-2xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent flex items-center gap-2">
            ⚡ ShopX
        </a>

        <!-- SEARCH -->
        <div class="hidden md:flex flex-1 mx-6 relative">

            <input type="text"
                   id="searchInput"
                   placeholder="Search products..."
                   class="w-full border rounded-full px-5 py-2 focus:ring-2 focus:ring-blue-500 outline-none">

            <span class="absolute right-4 top-2.5 text-gray-400">🔍</span>

        </div>

        <!-- RIGHT ACTIONS -->
        <div class="flex items-center gap-5">

            <!-- CART -->
            <a href="#"
               class="relative text-gray-700 hover:text-blue-600 transition">

                🛒

                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-1.5 rounded-full">
                    {{ session('cart_count', 0) }}
                </span>

            </a>

            <!-- USER DROPDOWN -->
            <div class="relative">

                <button id="userBtn"
                        class="flex items-center gap-2 text-gray-700 hover:text-blue-600">

                    👤 {{ auth()->user()->name }}

                    <span>▼</span>

                </button>

                <div id="dropdown"
                     class="hidden absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg overflow-hidden">

                    <a href="{{ route('dashboard') }}"
                       class="block px-4 py-2 hover:bg-gray-100">
                        Dashboard
                    </a>

                    <a href="#"
                       class="block px-4 py-2 hover:bg-gray-100">
                        Orders
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="w-full text-left px-4 py-2 text-red-500 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

            <!-- MOBILE MENU BUTTON -->
            <button id="menuBtn"
                    class="md:hidden text-2xl">
                ☰
            </button>

        </div>

    </div>

    <!-- CATEGORY BAR (DESKTOP) -->
    <div class="hidden md:block bg-gray-50 border-t">
        <div class="max-w-7xl mx-auto flex gap-3 overflow-x-auto p-3">

            <a href="{{ route('dashboard') }}"
               class="px-4 py-1 rounded-full bg-blue-600 text-white text-sm">
                All
            </a>

            @foreach($categories as $category)
                <a href="{{ route('category.products', $category->id) }}"
                   class="px-4 py-1 rounded-full bg-white border hover:bg-blue-500 hover:text-white text-sm">
                    {{ $category->name }}
                </a>
            @endforeach

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div id="mobileMenu"
         class="hidden md:hidden bg-white border-t p-4">

        <input type="text"
               placeholder="Search products..."
               class="w-full border rounded-full px-4 py-2 mb-3">

        <div class="flex flex-col gap-2">

            <a href="{{ route('dashboard') }}" class="py-2">All</a>

            @foreach($categories as $category)
                <a href="{{ route('category.products', $category->id) }}" class="py-2">
                    {{ $category->name }}
                </a>
            @endforeach

        </div>

    </div>

</header>

<script>
// DROPDOWN
document.getElementById("userBtn").addEventListener("click", function () {
    document.getElementById("dropdown").classList.toggle("hidden");
});

// MOBILE MENU
document.getElementById("menuBtn").addEventListener("click", function () {
    document.getElementById("mobileMenu").classList.toggle("hidden");
});

// SIMPLE SEARCH FILTER (frontend)
document.addEventListener("DOMContentLoaded", function () {

    let search = document.getElementById("searchInput");

    if (search) {
        search.addEventListener("keyup", function () {

            let value = this.value.toLowerCase();
            let products = document.querySelectorAll(".product-card");

            products.forEach(function (item) {

                let name = item.querySelector(".product-name")?.innerText.toLowerCase();

                if (name && name.includes(value)) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }

            });

        });
    }

});
</script>