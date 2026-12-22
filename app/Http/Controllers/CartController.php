<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Display shopping cart
    public function index()
    {
        $cart = session()->get('cart', []);

        $cartCount = collect($cart)->sum('quantity');

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('cart', compact('cart', 'cartCount', 'subtotal'));
    }

    // Add customized drink to cart
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'sugar_level' => 'required|in:0%,50%,70%,100%',
            'ice_level' => 'required|in:No Ice,Less Ice,Normal',
            'toppings_note' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if (
            !(bool) ($product->is_available ?? true) ||
            (method_exists($product, 'hasEnoughStock') &&
                !$product->hasEnoughStock(1))
        ) {
            return back()->with('error', 'This drink is currently unavailable.');
        }

        $cart = session()->get('cart', []);

        $options = [
            'sugar_level' => $validated['sugar_level'],
            'ice_level' => $validated['ice_level'],
            'toppings_note' => $validated['toppings_note'] ?? '',
        ];

        // Same drink with same customization shares one cart row
        $key = $product->id . '-' . md5(json_encode($options));

        if (isset($cart[$key])) {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => 1,
                'options' => $options,
            ];
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Drink added to your cart!');
    }

    // Increase or decrease quantity
    public function update(Request $request, $key)
    {
        $request->validate([
            'action' => 'required|in:increase,decrease',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$key])) {
            return back()->with('error', 'Cart item not found.');
        }

        if ($request->action === 'increase') {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key]['quantity']--;

            if ($cart[$key]['quantity'] <= 0) {
                unset($cart[$key]);
            }
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Cart updated successfully!');
    }

    // Remove product from cart
    public function remove($key)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$key])) {
            return back()->with('error', 'Cart item not found.');
        }

        unset($cart[$key]);

        session()->put('cart', $cart);

        return back()->with('success', 'Product removed from cart!');
    }

}
