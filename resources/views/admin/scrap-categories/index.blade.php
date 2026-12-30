@extends('admin.layout')

@section('title', 'Scrap Categories')

@section('content')

<div class="flex flex-wrap justify-between items-center
            gap-4 mb-6">

    <div>
        <h1 class="text-3xl font-bold text-[#104C5C]">
            Scrap Categories
        </h1>

        <p class="text-gray-500 mt-1">
            Manage recyclable material categories.
        </p>
    </div>

    <a href="{{ route('admin.scrap-categories.create') }}"
       class="bg-[#104C5C] hover:bg-[#167787]
              text-white px-5 py-3 rounded-lg">

        + Add Category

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
                <th class="p-4">Category Name</th>
                <th class="p-4">Description</th>
                <th class="p-4">Status</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($categories as $category)

                <tr class="border-b border-gray-200
                           hover:bg-gray-50">

                    <td class="p-4">
                        {{ $categories->firstItem() + $loop->index }}
                    </td>

                    <td class="p-4 font-medium">
                        {{ $category->name }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $category->description ?? 'N/A' }}
                    </td>

                    <td class="p-4">

                        @if($category->is_active)

                            <span class="bg-green-100
                                         text-green-700 px-3 py-1
                                         rounded-full text-sm">
                                Active
                            </span>

                        @else

                            <span class="bg-gray-200
                                         text-gray-700 px-3 py-1
                                         rounded-full text-sm">
                                Inactive
                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        <div class="flex items-center gap-2">

                            <a href="{{ route('admin.scrap-categories.edit', $category) }}"
                               class="bg-blue-600 text-white
                                      px-3 py-2 rounded-lg">
                                Edit
                            </a>

                            @if($category->rates_count === 0 && $category->pickup_items_count === 0)

                                <form
                                    method="POST"
                                    action="{{ route('admin.scrap-categories.destroy', $category) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this category?')">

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
                                    In use
                                </span>

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5"
                        class="p-6 text-center text-gray-500">
                        No categories found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">
    {{ $categories->links() }}
</div>

@endsection