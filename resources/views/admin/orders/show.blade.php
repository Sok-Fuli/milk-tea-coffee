
@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    <a href="{{ route('admin.orders.index') }}"
       class="text-orange-600 hover:underline">
        ← Back to Orders
    </a>

    <div class="flex justify-between items-center mt-6 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Order #{{ $order->id }}
            </h1>
            <p class="text-gray-500 mt-1">
                {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>

        <span class="px-4 py-2 rounded-full text-sm font-semibold bg-orange-100 text-orange-700">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-bold mb-4">Customer Information</h2>

            <p class="text-gray-600 mb-2">
                <strong>Name:</strong>
                {{ $order->customer->name ?? 'Unknown' }}
            </p>

            <p class="text-gray-600 mb-2">
                <strong>Phone:</strong>
                {{ $order->delivery_phone }}
            </p>

            <p class="text-gray-600">
                <strong>Address:</strong>
                {{ $order->delivery_address }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-bold mb-4">Payment Information</h2>

            <p class="text-gray-600 mb-2">
                <strong>Method:</strong>
                {{ strtoupper($order->payment->method ?? 'N/A') }}
            </p>

            <p class="text-gray-600 mb-2">
                <strong>Amount:</strong>
                ${{ number_format($order->payment->amount ?? 0, 2) }}
            </p>

            <p class="text-gray-600">
                <strong>Payment Status:</strong>
                {{ ucfirst($order->payment->status ?? 'Pending') }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
        <h2 class="text-xl font-bold mb-5">Ordered Drinks</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-orange-50">
                    <tr>
                        <th class="p-3">Product</th>
                        <th class="p-3">Quantity</th>
                        <th class="p-3">Unit Price</th>
                        <th class="p-3">Subtotal</th>
                        <th class="p-3">Customization</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-t">
                            <td class="p-3 font-medium">
                                {{ $item->product->name ?? 'Product unavailable' }}
                            </td>

                            <td class="p-3">{{ $item->quantity }}</td>

                            <td class="p-3">
                                ${{ number_format($item->unit_price, 2) }}
                            </td>

                            <td class="p-3 font-semibold">
                                ${{ number_format($item->unit_price * $item->quantity, 2) }}
                            </td>

                            <td class="p-3 text-sm text-gray-600">
                                Sugar: {{ $item->sugar_level ?? 'N/A' }}<br>
                                Ice: {{ $item->ice_level ?? 'N/A' }}<br>
                                Toppings: {{ $item->toppings_note ?? 'None' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-6">
            <p class="text-xl font-bold">
                Total: ${{ number_format($order->total_amount, 2) }}
            </p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-xl font-bold mb-4">Update Order Status</h2>

        <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
              method="POST">
            @csrf
            @method('PATCH')

            <div class="flex flex-col sm:flex-row gap-4">
                <select name="status"
                        class="border rounded-lg p-3 flex-1"
                        required>
                    @foreach(['pending', 'confirmed', 'processing', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}"
                            {{ $order->status === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold">
                    Update Status
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
