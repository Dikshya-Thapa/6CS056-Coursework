<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Kabaadi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-screen">

    <header class="bg-[#104C5C] text-white">

        <div class="max-w-6xl mx-auto p-4 flex flex-wrap
                    justify-between items-center gap-4">

            <a href="{{ route('admin.dashboard') }}"
               class="text-xl font-bold">
                Kabaadi Admin
            </a>

            <nav class="flex flex-wrap items-center gap-4">

                <a href="{{ route('admin.dashboard') }}"
                   class="hover:underline">
                    Dashboard
                </a>

                <a href="{{ route('admin.collectors.index') }}"
                   class="hover:underline">
                    Collectors
                </a>

                <a href="{{ route('admin.scrap-categories.index') }}"
                   class="hover:underline">
                    Categories
                </a>

                <a href="{{ route('admin.rates.index') }}"
                   class="hover:underline">
                    Rates
                </a>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700
                                   px-4 py-2 rounded-lg">
                        Logout
                    </button>

                </form>

            </nav>

        </div>

    </header>

    <main class="max-w-6xl mx-auto p-4 md:p-8">

        @if(session('success'))
            <div class="bg-green-100 text-green-700
                        p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>