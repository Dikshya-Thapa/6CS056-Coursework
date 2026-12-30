<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | Kabaadi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center
             justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-sm p-8">

        <h1 class="text-3xl font-bold text-[#104C5C]">
            Kabaadi
        </h1>

        <p class="text-gray-500 mt-2 mb-6">
             Create your Kabaadi account
        </p>

        <form method="POST" action="{{ route('register.store') }}">

            @csrf

            <!-- Full Name -->
            <div class="mb-4">
                <label for="name" class="block mb-2 font-medium">
                    Full Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >

                @error('name')
                    <p class="text-red-600 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Email Address -->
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

            <!-- Account Role -->
<div class="mb-4">

    <label for="role" class="block mb-2 font-medium">
        Register As
    </label>

    <select
        name="role"
        id="role"
        required
        class="w-full border border-gray-300
               rounded-lg p-3 bg-white"
    >

        <option value="household"
            @selected(old('role', 'household') === 'household')>

            Household User

        </option>

        <option value="collector"
            @selected(old('role') === 'collector')>

            Scrap Collector

        </option>

    </select>

    @error('role')
        <p class="text-red-600 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror

</div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block mb-2 font-medium">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >

                @error('password')
                    <p class="text-red-600 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label for="password_confirmation"
                       class="block mb-2 font-medium">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-[#104C5C] hover:bg-[#167787]
                       text-white rounded-lg p-3 font-medium"
            >
                Create Account
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?

            <a href="{{ route('login') }}"
               class="text-[#104C5C] font-semibold hover:underline">
                Sign In
            </a>
        </p>

    </div>

</body>
</html>