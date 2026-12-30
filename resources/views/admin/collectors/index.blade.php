<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Collectors | Kabaadi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-screen p-4 md:p-8">

    <div class="max-w-6xl mx-auto">

        <div class="flex justify-between items-center mb-6">

            <div>
                <h1 class="text-3xl font-bold text-[#104C5C]">
                    Manage Collectors
                </h1>

                <p class="text-gray-500 mt-1">
                    Review scrap collector applications.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="bg-[#104C5C] text-white px-4 py-2 rounded-lg">

                Dashboard

            </a>

        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700
                        rounded-lg p-4 mb-4">

                {{ session('success') }}

            </div>
        @endif

        @error('approval')
            <div class="bg-red-100 text-red-700
                        rounded-lg p-4 mb-4">

                {{ $message }}

            </div>
        @enderror

        <div class="bg-white rounded-xl shadow-sm
                    overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-[#104C5C] text-white">
                    <tr>
                        <th class="p-4">SN</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Registered Date</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($collectors as $collector)

                        <tr class="border-b border-gray-200
                                   hover:bg-gray-50">

                            <td class="p-4">
                                {{ $collectors->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4 font-medium">
                                {{ $collector->name }}
                            </td>

                            <td class="p-4">
                                {{ $collector->email }}
                            </td>

                            <td class="p-4">
                                {{ $collector->created_at->format('d M Y') }}
                            </td>

                            <td class="p-4">

                                @if($collector->collector_status === 'approved')

                                    <span class="bg-green-100 text-green-700
                                                 px-3 py-1 rounded-full text-sm">
                                        Approved
                                    </span>

                                @elseif($collector->collector_status === 'rejected')

                                    <span class="bg-red-100 text-red-700
                                                 px-3 py-1 rounded-full text-sm">
                                        Rejected
                                    </span>

                                @else

                                    <span class="bg-amber-100 text-amber-700
                                                 px-3 py-1 rounded-full text-sm">
                                        Pending
                                    </span>

                                @endif

                            </td>

                            <td class="p-4">

                                @if($collector->collector_status === 'pending')

                                    <form
                                        method="POST"
                                        action="{{ route('admin.collectors.updateStatus', $collector) }}"
                                        class="flex gap-2">

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            name="collector_status"
                                            value="approved"
                                            class="bg-green-600 text-white
                                                   px-3 py-2 rounded-lg
                                                   hover:bg-green-700">

                                            Approve

                                        </button>

                                        <button
                                            type="submit"
                                            name="collector_status"
                                            value="rejected"
                                            class="bg-red-600 text-white
                                                   px-3 py-2 rounded-lg
                                                   hover:bg-red-700">

                                            Reject

                                        </button>

                                    </form>

                                @else

                                    <span class="text-gray-400">
                                        Reviewed
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="p-6 text-center text-gray-500">

                                No collectors found.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-6">
            {{ $collectors->links() }}
        </div>

    </div>

</body>
</html>