
@extends('admin.layouts.app')

@section('title', 'Manage Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Order Management</h1>
        <p class="text-gray-500 mt-2">Manage and track customer orders.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500">Total Orders</p>
            <h2 class="text-3xl font-bold mt-2">{{ $totalOrders }}</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500">Pending Orders</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2">{{ $pendingOrders }}</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500">Completed Orders</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">{{ $completedOrders }}</h2>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold">All Orders</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-orange-50 text-gray-600 text-sm">
                    <tr>
                        <th class="p-4">Order ID</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr class="border-t hover:bg-orange-50">
                            <td class="p-4 font-semibold">#{{ $order->id }}</td>

                            <td class="p-4">
                                {{ $order->customer->name ?? 'Unknown' }}
                            </td>

                            <td class="p-4">
                                {{ $order->delivery_phone }}
                            </td>

                            <td class="p-4 font-semibold">
                                ${{ number_format($order->total_amount, 2) }}
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($order->status === 'completed') bg-green-100 text-green-700
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                    @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                                    @else bg-blue-100 text-blue-700
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td class="p-4 text-sm text-gray-500">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </td>

                            <td class="p-4">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="text-orange-600 font-semibold hover:underline">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
