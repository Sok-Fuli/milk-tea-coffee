<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
        // Display checkout page
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $productIds = collect($cart)->pluck('product_id')->unique();

        $products = Product::whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $checkoutItems = [];
        $subtotal = 0;

        foreach ($cart as $key => $item) {
            $product = $products->get($item['product_id']);
            $quantity = (int) $item['quantity'];

            if (!$product || $quantity < 1) {
                return redirect()->route('cart.index')
                    ->with('error', 'A cart item is no longer available.');
            }

            if (
                !(bool) ($product->is_available ?? true) ||
                (method_exists($product, 'hasEnoughStock') &&
                    !$product->hasEnoughStock($quantity))
            ) {
                return redirect()->route('cart.index')
                    ->with('error', $product->name . ' is unavailable or has insufficient stock.');
            }

            $lineTotal = (float) $product->price * $quantity;
            $subtotal += $lineTotal;

            $checkoutItems[] = [
                'key' => $key,
                'product' => $product,
                'quantity' => $quantity,
                'options' => $item['options'] ?? [],
                'line_total' => $lineTotal,
            ];
        }

        $deliveryFee = 0;
        $total = $subtotal + $deliveryFee;

        return view('checkout', compact(
            'checkoutItems',
            'subtotal',
            'deliveryFee',
            'total'
        ));
    }

    // Save customer order
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'delivery_phone' => 'required|string|max:30',
            'delivery_address' => 'required|string|max:1000',
            'payment_method' => 'required|in:cod,aba_pay',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $productIds = collect($cart)->pluck('product_id')->unique();

        $products = Product::whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        // Validate products and calculate prices again.
        $subtotal = 0;

        foreach ($cart as $item) {
            $product = $products->get($item['product_id']);
            $quantity = (int) $item['quantity'];

            if (!$product || $quantity < 1) {
                return redirect()->route('cart.index')
                    ->with('error', 'A cart item is invalid. Please review your cart.');
            }

            if (
                !(bool) ($product->is_available ?? true) ||
                (method_exists($product, 'hasEnoughStock') &&
                    !$product->hasEnoughStock($quantity))
            ) {
                return redirect()->route('cart.index')
                    ->with('error', $product->name . ' is unavailable or has insufficient stock.');
            }

            $subtotal += (float) $product->price * $quantity;
        }

        $deliveryFee = 0;
        $total = $subtotal + $deliveryFee;

        // Save order, items, and payment together.
        $order = DB::transaction(function () use (
            $cart,
            $products,
            $validated,
            $total
        ) {
            $order = Order::create([
                'customer_id' => auth()->id(),
                'delivery_phone' => $validated['delivery_phone'],
                'delivery_address' => $validated['delivery_address'],
                'status' => 'pending',
                'total_amount' => $total,
            ]);

            foreach ($cart as $item) {
                $product = $products->get($item['product_id']);
                $options = $item['options'] ?? [];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => $product->price,
                    'sugar_level' => $options['sugar_level'] ?? '70%',
                    'ice_level' => $options['ice_level'] ?? 'Less Ice',
                    'toppings_note' => $options['toppings_note'] ?? '',
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $validated['payment_method'],
                'amount' => $total,
                'status' => 'pending',
            ]);

            return $order;
        });

        // Clear cart only after successful database transaction.
        session()->forget('cart');

        return redirect()->route('checkout.success', $order->id);
    }

    // Display order confirmation
    public function success($orderId)
    {
        $order = Order::with([
            'items.product',
            'payment'
        ])
            ->where('customer_id', auth()->id())
            ->findOrFail($orderId);

        return view('order-success', compact('order'));
    }
}
