<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Milk Tea & Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 min-h-screen text-stone-800">
@extends('layouts.app')
@section('title', 'Order Details - Milk Tea & Coffee')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">

    <div class="bg-white rounded-2xl shadow p-6 md:p-8">

        <div class="text-center mb-8">
            <div class="text-5xl mb-3">🎉</div>
            <h1 class="text-2xl font-bold text-green-600">
                Order Placed Successfully!
            </h1>
            <p class="text-gray-500 mt-2">
                Thank you for ordering with us.
            </p>
        </div>

        <div class="border rounded-xl p-4 mb-6">
            <h2 class="font-bold text-lg mb-3">Order Information</h2>

            <div class="flex justify-between mb-2">
                <span class="text-gray-500">Order Number</span>
                <span class="font-semibold">#{{ $order->id }}</span>
            </div>

            <div class="flex justify-between mb-2">
                <span class="text-gray-500">Order Status</span>
                <span class="font-semibold">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="flex justify-between mb-2">
                <span class="text-gray-500">Payment Method</span>
                <span class="font-semibold">
                    {{ $order->payment?->method === 'cod' ? 'Cash on Delivery' : ($order->payment?->method === 'aba_pay' ? 'ABA Pay' : 'Not recorded') }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Payment Status</span>
                <span class="font-semibold">
                    {{ ucfirst($order->payment?->status ?? 'Not recorded') }}
                </span>
            </div>
        </div>

        <div class="border rounded-xl p-4 mb-6">
            <h2 class="font-bold text-lg mb-3">Delivery Information</h2>

            <p class="mb-2">
                <span class="text-gray-500">Phone:</span>
                {{ $order->delivery_phone }}
            </p>

            <p>
                <span class="text-gray-500">Address:</span>
                {{ $order->delivery_address }}
            </p>
        </div>

        <div class="border rounded-xl p-4 mb-6">
            <h2 class="font-bold text-lg mb-4">Your Ordered Drinks</h2>

            @foreach ($order->items as $item)
                <div class="border-b py-4 last:border-0">
                    <div class="flex justify-between gap-4">
                        <div>
                            <h3 class="font-semibold">
                                {{ $item->product?->name ?? 'Product unavailable' }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                Quantity: {{ $item->quantity }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Sugar: {{ $item->sugar_level ?? 'Default' }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Ice: {{ $item->ice_level ?? 'Default' }}
                            </p>

                            @if ($item->toppings_note)
                                <p class="text-sm text-gray-500">
                                    Toppings: {{ $item->toppings_note }}
                                </p>
                            @endif
                        </div>

                        <div class="font-semibold whitespace-nowrap">
                            ${{ number_format($item->unit_price * $item->quantity, 2) }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-between text-xl font-bold mb-6">
            <span>Total</span>
            <span class="text-green-600">
                ${{ number_format($order->total_amount, 2) }}
            </span>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('orders.index') }}"
               class="flex-1 text-center bg-green-600 text-white py-3 rounded-lg hover:bg-green-700">
                View My Orders
            </a>

            <a href="{{ route('home') }}"
               class="flex-1 text-center border py-3 rounded-lg hover:bg-gray-100">
                Continue Shopping
            </a>
        </div>
        <!-- <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ url('/') }}"
            class="flex-1 text-center bg-green-600 text-white py-3 rounded-lg hover:bg-green-700">
                Continue Shopping
            </a>
        </div> -->

    </div>
</div>
@endsection

</body>
</html>