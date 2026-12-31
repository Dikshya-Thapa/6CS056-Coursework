@extends('admin.layout')

@section('title', 'Scrap Rates')

@section('content')

<div class="flex flex-wrap justify-between items-center
            gap-4 mb-6">

    <div>
        <h1 class="text-3xl font-bold text-[#104C5C]">
            Scrap Rates
        </h1>

        <p class="text-gray-500 mt-1">
            Manage current scrap prices and rate history.
        </p>
    </div>

    <a href="{{ route('admin.rates.create') }}"
       class="bg-[#104C5C] hover:bg-[#167787]
              text-white px-5 py-3 rounded-lg">

        + Add Rate

    </a>

</div>

@error('delete')
    <div class="bg-red-100 text-red-700
                p-4 rounded-lg mb-4">
        {{ $message }}
    </div>
@enderror

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">

    <table class="w-full text-left">

        <thead class="bg-[#104C5C] text-white">
            <tr>
                <th class="p-4">SN</th>
                <th class="p-4">Scrap Category</th>
                <th class="p-4">Price per kg</th>
                <th class="p-4">Effective Date</th>
                <th class="p-4">Status</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($rates as $rate)

                <tr class="border-b border-gray-200
                           hover:bg-gray-50">

                    <td class="p-4">
                        {{ $rates->firstItem() + $loop->index }}
                    </td>

                    <td class="p-4 font-medium">
                        {{ $rate->scrapCategory->name }}
                    </td>

                    <td class="p-4 font-semibold text-[#104C5C]">
                        NPR {{ number_format($rate->price_per_kg, 2) }}
                    </td>

                    <td class="p-4">
                        {{ $rate->effective_date->format('d M Y') }}
                    </td>

                    <td class="p-4">

                        @if($rate->is_active)

                            <span class="bg-green-100 text-green-700
                                         px-3 py-1 rounded-full text-sm">
                                Active
                            </span>

                        @else

                            <span class="bg-gray-200 text-gray-700
                                         px-3 py-1 rounded-full text-sm">
                                Inactive
                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        <div class="flex gap-2 items-center">

                            <a href="{{ route('admin.rates.edit', $rate) }}"
                               class="bg-blue-600 text-white
                                      px-3 py-2 rounded-lg">
                                Edit
                            </a>

                            @if(!$rate->is_active)

                                <form
                                    method="POST"
                                    action="{{ route('admin.rates.destroy', $rate) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this rate?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-600 text-white
                                                   px-3 py-2 rounded-lg">
                                        Delete
                                    </button>

                                </form>

                            @else

                                <span class="text-gray-400 text-sm">
                                    Current rate
                                </span>

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6"
                        class="p-6 text-center text-gray-500">

                        No scrap rates found.

                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">
    {{ $rates->links() }}
</div>

@endsection