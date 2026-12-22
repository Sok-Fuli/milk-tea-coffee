<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Milk Tea & Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 min-h-screen text-stone-800">
@extends('layouts.app')
@section('title', 'My Orders - Milk Tea & Coffee')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold text-gray-800 mb-2">
        My Orders
    </h1>

    <p class="text-gray-500 mb-8">
        View and track your previous orders.
    </p>

    @forelse ($orders as $order)
        <div class="bg-white rounded-xl shadow-sm border p-5 mb-5">

            <div class="flex flex-col sm:flex-row justify-between gap-3 mb-4">
                <div>
                    <h2 class="font-bold text-lg">
                        Order #{{ $order->id }}
                    </h2>

                    <p class="text-sm text-gray-500">
                        {{ $order->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <div class="text-sm">
                    <span class="text-gray-500">Status:</span>
                    <span class="font-semibold text-orange-600">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="border-t border-b py-4 mb-4">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-3 py-2">
                        <span>
                            {{ $item->product?->name ?? 'Product unavailable' }}
                            × {{ $item->quantity }}
                        </span>

                        <span class="font-medium whitespace-nowrap">
                            ${{ number_format($item->unit_price * $item->quantity, 2) }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <p class="text-gray-500 text-sm">Total Amount</p>
                    <p class="text-xl font-bold text-green-600">
                        ${{ number_format($order->total_amount, 2) }}
                    </p>
                </div>

                <a href="{{ route('orders.show', $order->id) }}"
                   class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
                    View Details
                </a>
            </div>

        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-10 text-center">
            <div class="text-5xl mb-4">🧋</div>

            <h2 class="text-xl font-bold mb-2">
                No Orders Yet
            </h2>

            <p class="text-gray-500 mb-5">
                You haven't placed any orders yet.
            </p>

            <a href="{{ url('/') }}"
               class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
                Start Shopping
            </a>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $orders->links() }}
    </div>

</div>
@endsection
</body>
</html>