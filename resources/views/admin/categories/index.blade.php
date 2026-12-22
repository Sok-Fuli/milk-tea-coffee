
@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="flex flex-wrap justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-stone-800">
                Category Management
            </h1>
            <p class="text-stone-500 mt-2">
                Manage your Milk Tea & Coffee categories
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl font-semibold">
            + Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-stone-50 text-stone-600 text-sm">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Category Name</th>
                    <th class="p-4">Total Products</th>
                    <th class="p-4">Created At</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($categories as $category)
                    <tr class="hover:bg-stone-50">

                        <td class="p-4">#{{ $category->id }}</td>

                        <td class="p-4 font-semibold text-stone-800">
                            {{ $category->name }}
                        </td>

                        <td class="p-4">
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs">
                                {{ $category->products_count }} Products
                            </span>
                        </td>

                        <td class="p-4 text-stone-500 text-sm">
                            {{ $category->created_at?->format('d M Y') ?? '-' }}
                        </td>

                        <td class="p-4">
                            <div class="flex gap-3">

                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="text-blue-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="text-red-600 hover:underline">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center text-stone-400">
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

</div>

@endsection
