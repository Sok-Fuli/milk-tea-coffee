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

    <a href="{{ route('orders.index') }}"
       class="text-green-600 hover:underline mb-6 inline-block">
        ← Back to My Orders
    </a>

    <div class="bg-white rounded-2xl shadow p-6 md:p-8">

        <h1 class="text-2xl font-bold mb-2">
            Order #{{ $order->id }}
        </h1>

        <p class="text-gray-500 mb-6">
            Placed on {{ $order->created_at->format('d M Y, h:i A') }}
        </p>

        <div class="border rounded-xl p-4 mb-6">
            <h2 class="font-bold mb-3">Order Information</h2>

            <p class="mb-2">
                Order Status:
                <strong>{{ ucfirst($order->status) }}</strong>
            </p>

            <p class="mb-2">
                Payment Method:
                <strong>
                    {{ $order->payment?->method === 'cod' ? 'Cash on Delivery' : ($order->payment?->method === 'aba_pay' ? 'ABA Pay' : 'Not recorded') }}
                </strong>
            </p>

            <p>
                Payment Status:
                <strong>{{ ucfirst($order->payment?->status ?? 'Not recorded') }}</strong>
            </p>
        </div>

        <div class="border rounded-xl p-4 mb-6">
            <h2 class="font-bold mb-3">Delivery Information</h2>

            <p class="mb-2">
                Phone: {{ $order->delivery_phone }}
            </p>

            <p>
                Address: {{ $order->delivery_address }}
            </p>
        </div>

        <div class="border rounded-xl p-4 mb-6">
            <h2 class="font-bold mb-4">Ordered Drinks</h2>

            @foreach ($order->items as $item)
                <div class="border-b py-4 last:border-0">
                    <div class="flex justify-between gap-4">
                        <div>
                            <p class="font-semibold">
                                {{ $item->product?->name ?? 'Product unavailable' }}
                            </p>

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

                        <p class="font-semibold whitespace-nowrap">
                            ${{ number_format($item->unit_price * $item->quantity, 2) }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-between text-xl font-bold">
            <span>Total Amount</span>

            <span class="text-green-600">
                ${{ number_format($order->total_amount, 2) }}
            </span>
        </div>

    </div>
</div>
@endsection
</body>
</html>