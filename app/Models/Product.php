<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'stock',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'product_recipes')
            ->withPivot('quantity_required')
            ->withTimestamps();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Drink is orderable only if marked available and every recipe ingredient has stock > 0.
     */
    public function hasEnoughStock(int $quantity = 1): bool
    {
        if (!$this->is_available) {
            return false;
        }

        foreach ($this->ingredients as $ingredient) {
            $needed = (float) $ingredient->pivot->quantity_required * $quantity;
            if ((float) $ingredient->stock_qty < $needed) {
                return false;
            }
        }

        return true;
    }
}