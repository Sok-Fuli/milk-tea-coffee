@extends('admin.layouts.app')

@section('title', 'Inventory')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-stone-800">
                Ingredient Inventory
            </h1>
            <p class="text-stone-500 mt-2">
                Manage ingredient stock and restocking.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="bg-white px-5 py-3 rounded-xl shadow-sm">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <p class="text-stone-500">Total Ingredients</p>
            <h2 class="text-3xl font-bold mt-2">
                {{ $totalIngredients }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <p class="text-stone-500">Low Stock</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2">
                {{ $lowStock }}
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <p class="text-stone-500">Out of Stock</p>
            <h2 class="text-3xl font-bold text-red-600 mt-2">
                {{ $outOfStock }}
            </h2>
        </div>

    </div>

    <!-- Search and Filter -->
    <form method="GET"
          action="{{ route('admin.ingredients.index') }}"
          class="bg-white p-5 rounded-2xl shadow-sm mb-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search ingredient..."
                   class="border rounded-lg p-3">

            <select name="status" class="border rounded-lg p-3">
                <option value="">All Status</option>
                <option value="available" @selected($status === 'available')>
                    Available
                </option>
                <option value="low" @selected($status === 'low')>
                    Low Stock
                </option>
                <option value="out" @selected($status === 'out')>
                    Out of Stock
                </option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-orange-500 text-white px-5 rounded-lg">
                    Filter
                </button>

                <a href="{{ route('admin.ingredients.index') }}"
                   class="bg-gray-200 px-5 py-3 rounded-lg">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <!-- Inventory Table -->
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-stone-50 text-stone-600">
                <tr>
                    <th class="p-4">Ingredient</th>
                    <th class="p-4">Current Stock</th>
                    <th class="p-4">Reorder Level</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Stock Logs</th>
                    <th class="p-4">Restock</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($ingredients as $ingredient)

                    <tr>
                        <td class="p-4 font-semibold">
                            {{ $ingredient->name }}
                        </td>

                        <td class="p-4">
                            {{ number_format($ingredient->stock_qty, 2) }}
                            {{ $ingredient->unit }}
                        </td>

                        <td class="p-4">
                            {{ number_format($ingredient->reorder_threshold, 2) }}
                            {{ $ingredient->unit }}
                        </td>

                        <td class="p-4">
                            @if($ingredient->isOutOfStock())
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                                    Out of Stock
                                </span>
                            @elseif($ingredient->isLowStock())
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs">
                                    Low Stock
                                </span>
                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                    Available
                                </span>
                            @endif
                        </td>

                        <td class="p-4">
                            {{ $ingredient->stock_logs_count }}
                        </td>

                        <td class="p-4">
                            <form method="POST"
                                  action="{{ route('admin.ingredients.restock', $ingredient) }}"
                                  class="flex flex-col gap-2 min-w-48">

                                @csrf

                                <input type="number"
                                       name="quantity"
                                       min="0.01"
                                       step="0.01"
                                       max="1000000"
                                       required
                                       placeholder="Quantity ({{ $ingredient->unit }})"
                                       class="border rounded-lg p-2 w-full">

                                <input type="text"
                                       name="notes"
                                       placeholder="Notes (optional)"
                                       class="border rounded-lg p-2 w-full">

                                <button type="submit"
                                        class="bg-orange-500 hover:bg-orange-600 text-white p-2 rounded-lg">
                                    + Restock
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="p-10 text-center text-stone-400">
                            No ingredients found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $ingredients->links() }}
    </div>

</div>

@endsection
