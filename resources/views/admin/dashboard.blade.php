
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- Welcome -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-stone-800">
            Dashboard
        </h1>

        <p class="text-stone-500 mt-2">
            Welcome, {{ auth()->user()->name }}!
        </p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-stone-500">Total Products</p>
            <h3 class="text-3xl font-bold mt-3">
                {{ $totalProducts }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-stone-500">Categories</p>
            <h3 class="text-3xl font-bold mt-3">
                {{ $totalCategories }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-stone-500">Ingredients</p>
            <h3 class="text-3xl font-bold mt-3">
                {{ $totalIngredients }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-stone-500">Low Stock Items</p>
            <h3 class="text-3xl font-bold text-red-500 mt-3">
                {{ $lowStockIngredients }}
            </h3>
        </div>

    </div>

    <!-- Recent Products -->
    <section class="bg-white rounded-xl shadow-sm mt-8 p-6">

        <h3 class="text-xl font-bold text-stone-800 mb-5">
            Recent Products
        </h3>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="border-b text-stone-500 text-sm">
                        <th class="p-3">Product</th>
                        <th class="p-3">Category</th>
                        <th class="p-3">Price</th>
                        <th class="p-3">Availability</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)
                        <tr class="border-b hover:bg-stone-50">

                            <td class="p-3 font-medium">
                                {{ $product->name }}
                            </td>

                            <td class="p-3">
                                {{ $product->category?->name ?? 'Uncategorized' }}
                            </td>

                            <td class="p-3">
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td class="p-3">
                                @if ($product->hasEnoughStock())
                                    <span class="text-green-600">Available</span>
                                @else
                                    <span class="text-red-500">Unavailable</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-stone-400">
                                No products found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection
