<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $milkTea = Category::firstOrCreate(
            ['name' => 'Milk Tea'],
            ['description' => 'Signature brewed teas with milk, sweetness, and ice customization']
        );

        $coffee = Category::firstOrCreate(
            ['name' => 'Coffee'],
            ['description' => 'Freshly extracted espresso and iced coffee drinks']
        );

        $teaLeaves = Ingredient::updateOrCreate(
            ['name' => 'Assam Tea Leaves'],
            ['unit' => 'g', 'stock_qty' => 3000, 'reorder_threshold' => 800]
        );

        $freshMilk = Ingredient::updateOrCreate(
            ['name' => 'Fresh Milk'],
            ['unit' => 'ml', 'stock_qty' => 5000, 'reorder_threshold' => 1500]
        );

        $pearls = Ingredient::updateOrCreate(
            ['name' => 'Tapioca Pearls'],
            ['unit' => 'g', 'stock_qty' => 1200, 'reorder_threshold' => 400]
        );

        $espresso = Ingredient::updateOrCreate(
            ['name' => 'Espresso Beans'],
            ['unit' => 'g', 'stock_qty' => 1500, 'reorder_threshold' => 500]
        );

        $matchaPowder = Ingredient::updateOrCreate(
            ['name' => 'Ceremonial Matcha'],
            ['unit' => 'g', 'stock_qty' => 0, 'reorder_threshold' => 200] // Tests Out of Stock state
        );

        $bobaMilkTea = Product::updateOrCreate(
            ['name' => 'Classic Boba Milk Tea'],
            [
                'category_id' => $milkTea->id,
                'price' => 3.50,
                'is_available' => true,
            ]
        );
        $bobaMilkTea->ingredients()->sync([
            $teaLeaves->id => ['quantity_required' => 15],
            $freshMilk->id => ['quantity_required' => 120],
            $pearls->id => ['quantity_required' => 40],
        ]);

        $icedLatte = Product::updateOrCreate(
            ['name' => 'Iced Latte'],
            [
                'category_id' => $coffee->id,
                'price' => 3.25,
                'is_available' => true,
            ]
        );
        $icedLatte->ingredients()->sync([
            $espresso->id => ['quantity_required' => 18],
            $freshMilk->id => ['quantity_required' => 180],
        ]);

        $matchaLatte = Product::updateOrCreate(
            ['name' => 'Matcha Milk Tea'],
            [
                'category_id' => $milkTea->id,
                'price' => 3.75,
                'is_available' => true,
            ]
        );
        $matchaLatte->ingredients()->sync([
            $matchaPowder->id => ['quantity_required' => 10],
            $freshMilk->id => ['quantity_required' => 150],
        ]);
    }
}