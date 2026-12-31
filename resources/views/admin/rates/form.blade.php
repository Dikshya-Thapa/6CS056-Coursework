@extends('admin.layout')

@section('title', $rate->exists ? 'Edit Rate' : 'Add Rate')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl
            shadow-sm p-8">

    <h1 class="text-2xl font-bold text-[#104C5C] mb-6">
        {{ $rate->exists ? 'Edit Rate' : 'Add Rate' }}
    </h1>

    <form method="POST"
          action="{{ $rate->exists
              ? route('admin.rates.update', $rate)
              : route('admin.rates.store') }}">

        @csrf

        @if($rate->exists)
            @method('PUT')
        @endif

        <!-- Scrap Category -->

        <div class="mb-4">

            <label for="scrap_category_id"
                   class="block mb-2 font-medium">
                Scrap Category
            </label>

            @if($rate->exists)

                <input
                    id="scrap_category_id"
                    type="text"
                    value="{{ $rate->scrapCategory->name }}"
                    readonly
                    class="w-full border border-gray-300
                           bg-gray-100 p-3 rounded-lg"
                >

            @else

                <select
                    id="scrap_category_id"
                    name="scrap_category_id"
                    required
                    class="w-full border border-gray-300
                           p-3 rounded-lg bg-white">

                    <option value="">
                        Select Scrap Category
                    </option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected((string) old('scrap_category_id') === (string) $category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            @endif

            @error('scrap_category_id')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Price -->

        <div class="mb-4">

            <label for="price_per_kg"
                   class="block mb-2 font-medium">
                Price Per KG (NPR)
            </label>

            <input
                type="number"
                id="price_per_kg"
                name="price_per_kg"
                value="{{ old('price_per_kg', $rate->price_per_kg) }}"
                min="0.01"
                max="99999999.99"
                step="0.01"
                required
                class="w-full border border-gray-300
                       p-3 rounded-lg"
            >

            @error('price_per_kg')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Effective Date -->

        <div class="mb-4">

            <label for="effective_date"
                   class="block mb-2 font-medium">
                Effective Date
            </label>

            <input
                type="date"
                id="effective_date"
                name="effective_date"
                value="{{ old('effective_date', $rate->effective_date?->format('Y-m-d')) }}"
                max="{{ now()->toDateString() }}"
                required
                class="w-full border border-gray-300
                       p-3 rounded-lg"
            >

            @error('effective_date')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Status -->

        <div class="mb-6">

            <label for="is_active"
                   class="block mb-2 font-medium">
                Status
            </label>

            <select
                id="is_active"
                name="is_active"
                class="w-full border border-gray-300
                       p-3 rounded-lg bg-white">

                <option value="1"
                    @selected((string) old('is_active', (int) $rate->is_active) === '1')>
                    Active
                </option>

                <option value="0"
                    @selected((string) old('is_active', (int) $rate->is_active) === '0')>
                    Inactive
                </option>

            </select>

            <p class="text-sm text-gray-500 mt-2">
                Activating this rate will deactivate other rates
                for the same category.
            </p>

            @error('is_active')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <div class="flex justify-end gap-3">

            <a href="{{ route('admin.rates.index') }}"
               class="border border-gray-300
                      px-5 py-3 rounded-lg">
                Cancel
            </a>

            <button type="submit"
                    class="bg-[#104C5C] hover:bg-[#167787]
                           text-white px-5 py-3 rounded-lg">

                {{ $rate->exists ? 'Update Rate' : 'Create Rate' }}

            </button>

        </div>

    </form>

</div>

@endsection