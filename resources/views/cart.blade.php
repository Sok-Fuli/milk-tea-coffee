
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Shopping Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen text-stone-800">

<div class="max-w-5xl mx-auto px-6 py-12">

    <!-- Back to Menu -->
    <a href="{{ url('/#menu') }}"
       class="text-orange-600 hover:underline font-medium">
        ← Continue Shopping
    </a>

    <!-- Page Heading -->
    <div class="mt-8 mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">My Shopping Cart</h1>
            <p class="text-sm text-stone-500 mt-2">
                Review your favorite drinks before checkout.
            </p>
        </div>

        <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm font-semibold">
            {{ $cartCount }} Items
        </span>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if(count($cart) > 0)

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Cart Products -->
            <div class="lg:col-span-2 space-y-4">

                @foreach($cart as $key => $item)

                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-orange-100">

                        <div class="flex flex-col sm:flex-row justify-between gap-5">

                            <!-- Drink Information -->
                            <div class="flex gap-4">

                                <div class="w-20 h-20 bg-orange-100 rounded-xl flex items-center justify-center text-4xl shrink-0">
                                    🧋
                                </div>

                                <div>
                                    <h3 class="font-bold text-lg">
                                        {{ $item['name'] }}
                                    </h3>

                                    <p class="text-orange-600 font-semibold mt-1">
                                        ${{ number_format($item['price'], 2) }}
                                    </p>

                                    <div class="text-sm text-stone-500 mt-3 space-y-1">
                                        <p>
                                            Sugar:
                                            {{ $item['options']['sugar_level'] }}
                                        </p>

                                        <p>
                                            Ice:
                                            {{ $item['options']['ice_level'] }}
                                        </p>

                                        @if(!empty($item['options']['toppings_note']))
                                            <p>
                                                Toppings:
                                                {{ $item['options']['toppings_note'] }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                            </div>

                            <!-- Quantity and Price -->
                            <div class="sm:text-right flex sm:flex-col justify-between items-center sm:items-end">

                                                                
                                <div class="flex items-center gap-2 mt-2">

                                    <form action="{{ route('cart.update', $key) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-orange-100 font-bold">
                                            -
                                        </button>
                                    </form>

                                    <span class="font-semibold">
                                        {{ $item['quantity'] }}
                                    </span>

                                    <form action="{{ route('cart.update', $key) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-orange-100 font-bold">
                                            +
                                        </button>
                                    </form>

                                </div>

                                <form action="{{ route('cart.remove', $key) }}" method="POST"
                                    onsubmit="return confirm('Remove this drink from your cart?')">
                                    @csrf
                                    <button type="submit"
                                            class="text-red-500 hover:text-red-700 text-sm mt-3">
                                        Remove
                                    </button>
                                </form>


                                <p class="font-bold text-lg text-stone-900 mt-2">
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </p>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-orange-100 h-fit">

                <h2 class="text-xl font-bold mb-6">
                    Order Summary
                </h2>

                <div class="flex justify-between text-sm mb-4">
                    <span class="text-stone-500">Subtotal</span>
                    <span class="font-semibold">
                        ${{ number_format($subtotal, 2) }}
                    </span>
                </div>

                <div class="flex justify-between text-sm mb-4">
                    <span class="text-stone-500">Delivery Fee</span>
                    <span class="font-semibold">$0.00</span>
                </div>

                <div class="border-t border-stone-200 pt-4 flex justify-between">
                    <span class="font-bold text-lg">Total</span>

                    <span class="font-bold text-xl text-orange-600">
                        ${{ number_format($subtotal, 2) }}
                    </span>
                </div>

                <a href="{{ route('checkout.index') }}"
                    class="block w-full mt-6 bg-orange-500 hover:bg-orange-600 text-white text-center py-3 rounded-xl font-semibold transition">
                        Proceed to Checkout →
                </a>

                <p class="text-xs text-center text-stone-400 mt-4">
                    Checkout will be available in the next step.
                </p>

            </div>

        </div>

    @else

        <!-- Empty Cart -->
        <div class="bg-white rounded-2xl p-10 text-center shadow-sm">

            <div class="text-5xl mb-4">🛍️</div>

            <h2 class="text-xl font-bold">
                Your cart is empty
            </h2>

            <p class="text-gray-500 mt-2">
                Looks like you haven't added anything yet.
            </p>

            <a href="{{ url('/#menu') }}"
               class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl mt-6 transition">
                Explore Menu
            </a>

        </div>

    @endif

</div>

</body>
</html>
