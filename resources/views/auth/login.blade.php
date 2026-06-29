<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .neo {
            background: linear-gradient(145deg, #f0f0f0, #ffffff);
            box-shadow: 10px 10px 25px #d9d9d9,
                        -10px -10px 25px #ffffff;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-md p-8 rounded-3xl neo">

    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
        Welcome Back
    </h2>

    @if (session('error'))
        <div class="bg-red-100 text-red-600 p-3 mb-4 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-100 text-green-600 p-3 mb-4 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('post.login') }}" method="POST">
        @csrf

        <input type="email" name="email" value="{{ old('email') }}"
            placeholder="Email Address"
            class="w-full mb-4 p-3 rounded-xl bg-gray-100 focus:ring-2 focus:ring-blue-500 outline-none">

        <input type="password" name="password"
            placeholder="Password"
            class="w-full mb-6 p-3 rounded-xl bg-gray-100 focus:ring-2 focus:ring-blue-500 outline-none">

        <button type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition">
            Login
        </button>
    </form>

    <p class="text-center text-sm mt-5 text-gray-600">
        Don't have account?
        <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">
            Register
        </a>
    </p>

</div>

</body>
</html>