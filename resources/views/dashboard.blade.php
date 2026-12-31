<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Kabaadi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-screen p-4 md:p-8">

    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm p-8">

        <h1 class="text-3xl font-bold text-[#104C5C]">
            Welcome, {{ auth()->user()->name }}
        </h1>

        <p class="text-gray-600 mt-2">
            Your role: {{ ucfirst(auth()->user()->role) }}
        </p>

        <!-- Admin Management Buttons -->

        @if(auth()->user()->role === 'admin')

            <div class="mt-6 flex flex-wrap gap-3">

                <a href="{{ route('admin.collectors.index') }}"
                   class="inline-block bg-[#104C5C] text-white
                          px-5 py-3 rounded-lg hover:bg-[#167787]">

                    Manage Collectors

                </a>

                <a href="{{ route('admin.scrap-categories.index') }}"
                   class="inline-block bg-[#104C5C] text-white
                          px-5 py-3 rounded-lg hover:bg-[#167787]">

                    Manage Categories
                    <a href="{{ route('admin.rates.index') }}"
   class="inline-block bg-[#104C5C] text-white
          px-5 py-3 rounded-lg hover:bg-[#167787]">

    Manage Rates

</a>

                </a>

            </div>

        @endif

        <!-- Logout -->

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-6">

            @csrf

            <button
                type="submit"
                class="bg-red-600 hover:bg-red-700
                       text-white px-5 py-2 rounded-lg"
            >
                Logout
            </button>

        </form>

    </div>

</body>
</html>