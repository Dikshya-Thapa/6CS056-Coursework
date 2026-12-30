<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Account Approval | Kabaadi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center
             justify-center p-4">

    <div class="w-full max-w-lg bg-white rounded-xl
                shadow-sm p-8 text-center">

        <h1 class="text-3xl font-bold text-[#104C5C] mb-4">
            Kabaadi
        </h1>

        @if(auth()->user()->collector_status === 'rejected')

            <span class="inline-block bg-red-100 text-red-700
                         rounded-full px-4 py-2 mb-4">

                Application Rejected

            </span>

            <h2 class="text-xl font-semibold mb-2">
                Your application was rejected
            </h2>

            <p class="text-gray-600">
                Please contact the administrator
                for further information.
            </p>

        @elseif(auth()->user()->collector_status === 'approved')

            <span class="inline-block bg-green-100 text-green-700
                         rounded-full px-4 py-2 mb-4">

                Approved

            </span>

            <h2 class="text-xl font-semibold mb-2">
                Your account is approved
            </h2>

            <a href="{{ route('collector.dashboard') }}"
               class="inline-block mt-4 text-[#104C5C]
                      font-semibold hover:underline">

                Go to Dashboard

            </a>

        @else

            <span class="inline-block bg-amber-100 text-amber-700
                         rounded-full px-4 py-2 mb-4">

                Pending Approval

            </span>

            <h2 class="text-xl font-semibold mb-2">
                Your account is under review
            </h2>

            <p class="text-gray-600">
                Please wait until the administrator approves
                your collector account.
            </p>

        @endif

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-6">

            @csrf

            <button type="submit"
                    class="bg-[#104C5C] hover:bg-[#167787]
                           text-white px-6 py-3 rounded-lg">

                Logout

            </button>

        </form>

    </div>

</body>
</html>