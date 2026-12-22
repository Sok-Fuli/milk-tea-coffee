
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Milk Tea & Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen text-stone-800">

<div class="max-w-6xl mx-auto px-6 py-12">

    <a href="{{ route('cart.index') }}"
       class="text-orange-600 hover:underline">
        ← Back to Cart
    </a>

    <h1 class="text-3xl font-bold mt-8 mb-2">Checkout</h1>
    <p class="text-stone-500 mb-8">
        Complete your delivery information and place your order.
    </p>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Customer Information -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-7 shadow-sm">

            <h2 class="text-xl font-bold mb-6">
                Delivery Information
            </h2>

            <form action="{{ route('checkout.place') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-semibold mb-2">
                        Customer Name
                    </label>

                    <input type="text"
                           value="{{ auth()->user()->name }}"
                           readonly
                           class="w-full border border-stone-200 rounded-xl px-4 py-3 bg-stone-100">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold mb-2">
                        Phone Number *
                    </label>

                    <input type="text"
                           name="delivery_phone"
                           value="{{ old('delivery_phone') }}"
                           required
                           maxlength="30"
                           placeholder="Enter your phone number"
                           class="w-full border border-stone-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-orange-400">
                </div>

                <div class="mb-7">
                    <label class="block text-sm font-semibold mb-2">
                        Delivery Address *
                    </label>

                    <textarea name="delivery_address"
                              rows="4"
                              required
                              maxlength="1000"
                              placeholder="Enter your full delivery address"
                              class="w-full border border-stone-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-orange-400">{{ old('delivery_address') }}</textarea>
                </div>

                <div class="border-t pt-6">

                    <h2 class="text-xl font-bold mb-5">
                        Payment Method
                    </h2>

                    <label class="flex items-center gap-3 border border-stone-200 rounded-xl p-4 mb-3 cursor-pointer hover:border-orange-400">
                        <input type="radio"
                               name="payment_method"
                               value="cod"
                               {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                               required>

                        <div>
                            <p class="font-semibold">Cash on Delivery</p>
                            <p class="text-xs text-stone-500">
                                Pay when your drinks arrive.
                            </p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 border border-stone-200 rounded-xl p-4 cursor-pointer hover:border-orange-400">
                        <input type="radio"
                               name="payment_method"
                               value="aba_pay"
                               {{ old('payment_method') === 'aba_pay' ? 'checked' : '' }}>

                        <div>
                            <p class="font-semibold">ABA Pay</p>
                            <p class="text-xs text-stone-500">
                                ABA payment integration will be added later.
                            </p>
                        </div>
                    </label>

                </div>

                <button type="submit"
                        class="w-full mt-8 bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-xl font-bold transition">
                    Place Order
                </button>

            </form>

        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-2xl p-6 shadow-sm h-fit">

            <h2 class="text-xl font-bold mb-6">
                Your Order
            </h2>

            @foreach($checkoutItems as $item)

                <div class="flex justify-between gap-3 mb-5 pb-4 border-b border-stone-100">

                    <div>
                        <p class="font-semibold">
                            {{ $item['product']->name }}
                        </p>

                        <p class="text-xs text-stone-500 mt-1">
                            Quantity: {{ $item['quantity'] }}
                        </p>

                        <p class="text-xs text-stone-500">
                            Sugar: {{ $item['options']['sugar_level'] ?? '70%' }}
                        </p>

                        <p class="text-xs text-stone-500">
                            Ice: {{ $item['options']['ice_level'] ?? 'Less Ice' }}
                        </p>

                        @if(!empty($item['options']['toppings_note']))
                            <p class="text-xs text-stone-500">
                                Toppings: {{ $item['options']['toppings_note'] }}
                            </p>
                        @endif
                    </div>

                    <p class="font-semibold whitespace-nowrap">
                        ${{ number_format($item['line_total'], 2) }}
                    </p>

                </div>

            @endforeach

            <div class="flex justify-between mb-4 text-sm">
                <span class="text-stone-500">Subtotal</span>
                <span>${{ number_format($subtotal, 2) }}</span>
            </div>

            <div class="flex justify-between mb-4 text-sm">
                <span class="text-stone-500">Delivery Fee</span>
                <span>${{ number_format($deliveryFee, 2) }}</span>
            </div>

            <div class="border-t pt-4 flex justify-between">
                <span class="font-bold text-lg">Total</span>

                <span class="font-bold text-xl text-orange-600">
                    ${{ number_format($total, 2) }}
                </span>
            </div>

        </div>

    </div>

</div>

</body>
</html>
