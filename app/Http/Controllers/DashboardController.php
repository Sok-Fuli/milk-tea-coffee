<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalIngredients = Ingredient::count();

        $lowStockIngredients = Ingredient::whereColumn(
            'stock_qty',
            '<=',
            'reorder_threshold'
        )->count();

        $products = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalIngredients',
            'lowStockIngredients',
            'products'
        ));
    }

    public function staff(): View
    {
        return view('staff.dashboard');
    }
}