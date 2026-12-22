<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Milk Tea',
            'Coffee',
            'Fruit Tea',
            'Smoothies',
            'Toppings',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['name' => $name]
            );
        }
    }
}