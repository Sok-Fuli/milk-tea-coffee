<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'stock_qty',
        'reorder_threshold',
    ];

    protected function casts(): array
    {
        return [
            'stock_qty' => 'decimal:2',
            'reorder_threshold' => 'decimal:2',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_recipes')
            ->withPivot('quantity_required')
            ->withTimestamps();
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->stock_qty <= (float) $this->reorder_threshold;
    }

    public function isOutOfStock(): bool
    {
        return (float) $this->stock_qty <= 0;
    }
}