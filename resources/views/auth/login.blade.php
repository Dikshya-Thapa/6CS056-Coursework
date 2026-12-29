<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Kabaadi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-sm p-8">

        <h1 class="text-3xl font-bold text-[#104C5C]">
            Kabaadi
        </h1>

        <p class="text-gray-500 mt-2 mb-6">
            Sign in to your account
        </p>

        <form method="POST" action="{{ route('login.store') }}">

            @csrf

            <div class="mb-4">

                <label for="email" class="block mb-2 font-medium">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >

                @error('email')
                    <p class="text-red-600 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="mb-6">

                <label for="password" class="block mb-2 font-medium">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >

                @error('password')
                    <p class="text-red-600 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <button
                type="submit"
                class="w-full bg-[#104C5C] hover:bg-[#167787]
                       text-white rounded-lg p-3 font-medium"
            >
                Sign In
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">

    Don't have an account?

    <a href="{{ route('register') }}"
       class="text-[#104C5C] font-semibold hover:underline">

        Create Account

    </a>

</p>

    </div>

</body>
</html>