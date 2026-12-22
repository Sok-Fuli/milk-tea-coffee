<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ingredient;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;

class IngredientController extends Controller
{
    // Display ingredient inventory
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');

        $ingredients = Ingredient::query()
            ->withCount('stockLogs')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($status === 'out', function ($query) {
                $query->where('stock_qty', '<=', 0);
            })
            ->when($status === 'low', function ($query) {
                $query->whereColumn(
                    'stock_qty',
                    '<=',
                    'reorder_threshold'
                )->where('stock_qty', '>', 0);
            })
            ->when($status === 'available', function ($query) {
                $query->whereColumn(
                    'stock_qty',
                    '>',
                    'reorder_threshold'
                );
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalIngredients = Ingredient::count();
        $outOfStock = Ingredient::where('stock_qty', '<=', 0)->count();

        $lowStock = Ingredient::whereColumn(
            'stock_qty',
            '<=',
            'reorder_threshold'
        )->where('stock_qty', '>', 0)->count();

        return view('admin.ingredients.index', compact(
            'ingredients',
            'search',
            'status',
            'totalIngredients',
            'outOfStock',
            'lowStock'
        ));
    }

    // Restock an ingredient
    public function restock(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|gt:0|max:1000000',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated, $ingredient) {

            $ingredient = Ingredient::whereKey($ingredient->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (float) $validated['quantity'];

            $ingredient->increment('stock_qty', $quantity);

            StockLog::create([
                'ingredient_id' => $ingredient->id,
                'user_id' => auth()->id(),
                'order_id' => null,
                'change_type' => 'restock',
                'quantity_delta' => $quantity,
                'notes' => $validated['notes'] ?? 'Ingredient restocked',
            ]);
        });

        return redirect()
            ->route('admin.ingredients.index')
            ->with('success', $ingredient->name . ' restocked successfully!');
    }
}
