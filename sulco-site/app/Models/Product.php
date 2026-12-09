<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'artist',
        'genre',
        'price',
        'year',
        'stock',
        'badge',
        'colors',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'year' => 'integer',
            'stock' => 'integer',
            'colors' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeByCategoryName(Builder $query, ?string $category): Builder
    {
        if (! $category || $category === 'Todos') {
            return $query;
        }

        return $query->whereHas('category', fn (Builder $q) => $q->where('name', $category));
    }

    public function palette(): array
    {
        $colors = $this->colors ?: [];

        return [
            $colors[0] ?? '#f8ce74',
            $colors[1] ?? '#ff6a00',
            $colors[2] ?? '#9f2c00',
        ];
    }

    public function isLowStock(): bool
    {
        return $this->stock <= 3;
    }
}
