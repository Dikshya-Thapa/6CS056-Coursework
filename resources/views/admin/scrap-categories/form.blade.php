@extends('admin.layout')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-8">

    <h1 class="text-2xl font-bold text-[#104C5C] mb-6">

        {{ $category->exists ? 'Edit Category' : 'Add Category' }}

    </h1>

    <form method="POST"
          action="{{ $category->exists
              ? route('admin.scrap-categories.update', $category)
              : route('admin.scrap-categories.store') }}">

        @csrf

        @if($category->exists)
            @method('PUT')
        @endif

        <!-- Category Name -->

        <div class="mb-4">

            <label for="name" class="block mb-2 font-medium">
                Category Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category->name) }}"
                required
                maxlength="255"
                class="w-full border border-gray-300
                       p-3 rounded-lg"
            >

            @error('name')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Description -->

        <div class="mb-4">

            <label for="description"
                   class="block mb-2 font-medium">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                rows="4"
                class="w-full border border-gray-300
                       p-3 rounded-lg"
            >{{ old('description', $category->description) }}</textarea>

            @error('description')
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
                    @selected((string) old('is_active', (int) $category->is_active) === '1')>

                    Active

                </option>

                <option value="0"
                    @selected((string) old('is_active', (int) $category->is_active) === '0')>

                    Inactive

                </option>

            </select>

            @error('is_active')
                <p class="text-red-600 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <div class="flex justify-end gap-3">

            <a href="{{ route('admin.scrap-categories.index') }}"
               class="border border-gray-300
                      px-5 py-3 rounded-lg">

                Cancel

            </a>

            <button type="submit"
                    class="bg-[#104C5C] hover:bg-[#167787]
                           text-white px-5 py-3 rounded-lg">

                {{ $category->exists ? 'Update Category' : 'Create Category' }}

            </button>

        </div>

    </form>

</div>

@endsection