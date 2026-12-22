
@extends('layouts.app')

@section('title', 'My Account')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold text-stone-900 mb-2">
        My Account
    </h1>
    <p class="text-stone-500 mb-8">
        Manage your personal information and view your orders.
    </p>

    <!-- Profile Information -->
    <div class="bg-white rounded-2xl shadow-sm border border-orange-100 p-6 mb-8">

        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center">
                <i data-lucide="user-round" class="w-8 h-8"></i>
            </div>

            <div>
                <h2 class="text-xl font-bold text-stone-800">
                    {{ $user->name }}
                </h2>
                <p class="text-sm text-stone-500">
                    {{ $user->email }}
                </p>
            </div>
        </div>

        <div class="border-t pt-5 grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-stone-500">Full Name</p>
                <p class="font-semibold">{{ $user->name }}</p>
            </div>

            <div>
                <p class="text-sm text-stone-500">Email Address</p>
                <p class="font-semibold">{{ $user->email }}</p>
            </div>

            <div>
                <p class="text-sm text-stone-500">Account Type</p>
                <p class="font-semibold">{{ ucfirst($user->role) }}</p>
            </div>

            <div>
                <p class="text-sm text-stone-500">Loyalty Points</p>
                <p class="font-semibold">{{ $user->loyalty_points ?? 0 }} points</p>
            </div>

        </div>
    </div>
        
    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-sm border border-orange-100 p-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">Recent Orders</h2>

            <a href="{{ route('orders.index') }}"
            class="text-orange-600 hover:underline text-sm font-semibold">
                View All
            </a>
        </div>

        @forelse($orders as $order)

            <div class="border-t py-4 flex flex-wrap justify-between items-center gap-4">

                <div>
                    <p class="font-bold">Order #{{ $order->id }}</p>

                    <p class="text-sm text-stone-500">
                        {{ $order->created_at->format('d M Y, h:i A') }}
                    </p>

                    <p class="text-sm text-stone-600 mt-1">
                        {{ $order->items->sum('quantity') }} drinks
                    </p>
                </div>

                <div class="text-right">
                    <p class="font-bold">
                        ${{ number_format($order->total_amount, 2) }}
                    </p>

                    <p class="text-sm text-orange-600 mb-2">
                        {{ ucfirst($order->status) }}
                    </p>

                    <a href="{{ route('orders.show', $order->id) }}"
                    class="text-sm text-orange-600 font-semibold hover:underline">
                        View Details
                    </a>
                </div>

            </div>

        @empty

            <p class="text-center text-stone-500 py-8">
                Your order history appears here.
            </p>

        @endforelse

    </div>

    <!-- Logout Button - Centered at Bottom -->
    <div class="flex justify-center mt-8 mb-6">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="bg-red-500 hover:bg-red-600 text-white px-10 py-3 rounded-xl font-semibold shadow-sm transition duration-200">
                Logout
            </button>
        </form>

    </div>


</div>
@endsection
