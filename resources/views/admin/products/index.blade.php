@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-stone-800">
                    Product Management
                </h1>
                <p class="text-stone-500 mt-2">
                    Manage your Milk Tea & Coffee products
                </p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl font-semibold">
                + Add Product
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif


        <!-- Search and Filters -->
        <form method="GET"
            action="{{ route('admin.products.index') }}"
            class="bg-white p-5 rounded-2xl shadow-sm mb-6">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <!-- Search -->
                <input
                    type="text"
                    name="search"
                    value="{{ request('search', '') }}"
                    placeholder="Search product name..."
                    class="border rounded-lg p-3 w-full"
                >

                <!-- Category -->
                <select name="category"
                        class="border rounded-lg p-3 w-full">

                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                <!-- Availability -->
                <select name="status"
                        class="border rounded-lg p-3 w-full">

                    <option value="">All Status</option>

                    <option value="available"
                        {{ $status === 'available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="unavailable"
                        {{ $status === 'unavailable' ? 'selected' : '' }}>
                        Unavailable
                    </option>

                </select>

                <!-- Buttons -->
                <div class="flex gap-2">

                    <button type="submit"
                        class="bg-orange-500 text-white px-5 rounded-lg hover:bg-orange-600">
                        Search
                    </button>

                    <a href="{{ route('admin.products.index') }}"
                    class="bg-gray-200 px-5 py-3 rounded-lg">
                        Reset
                    </a>

                </div>

            </div>

        </form>

        <!-- Product Table -->
        <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">

            <table class="w-full text-left">
                <thead class="bg-stone-50 text-stone-600 text-sm">
                    <tr>
                        <th class="p-4">Image</th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($products as $product)
                        <tr class="hover:bg-stone-50">
                            <td class="p-4">
                                @if($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-16 h-16 object-cover rounded-xl border"
                                    >
                                @else
                                    <div class="w-16 h-16 bg-stone-100 rounded-xl flex items-center justify-center">
                                        <span class="text-xs text-stone-400">No Image</span>
                                    </div>
                                @endif
                            </td>


                            <td class="p-4">
                                <div class="font-semibold text-stone-800">
                                    {{ $product->name }}
                                </div>
                                <div class="text-xs text-stone-400">
                                    ID: {{ $product->id }}
                                </div>
                            </td>

                            <td class="p-4 text-stone-600">
                                {{ $product->category?->name ?? 'Uncategorized' }}
                            </td>

                            <td class="p-4 font-medium">
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td class="p-4">
                                {{ $product->stock }}
                            </td>

                            <td class="p-4">
                                @if($product->is_available)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                        Available
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                        Unavailable
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex gap-3">

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-stone-400">
                                No products found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $products->links() }}
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.dashboard') }}"
               class="text-stone-500 hover:text-orange-600">
                ← Back to Dashboard
            </a>
        </div>

    </div>

@endsection
