<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'sku', 'size', 'color', 'price_override', 'stock', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price_override' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Prix effectif : price_override si défini, sinon base_price du produit
     */
    public function getPriceAttribute(): float
    {
        return $this->price_override ?? $this->product->base_price;
    }

    /**
     * Label lisible : "Taille M / Rouge"
     */
    public function getLabelAttribute(): string
    {
        $parts = [];
        if ($this->size) {
            $parts[] = 'Taille ' . $this->size;
        }
        if ($this->color) {
            $parts[] = $this->color;
        }

        return implode(' / ', $parts);
    }
}