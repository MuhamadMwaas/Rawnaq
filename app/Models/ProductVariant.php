<?php

namespace App\Models;

use Database\Factories\ProductVariantFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    /** @use HasFactory<ProductVariantFactory> */
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'product_id', 'sku', 'size_id', 'color_id',
        'price_override', 'stock_quantity', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_override' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class);
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    /** Variant price or product fallback (spec §5.1 price_override). */
    public function effectivePrice(): string
    {
        return (string) ($this->price_override ?? $this->product->effectivePrice());
    }

    public function hasStock(int $qty = 1): bool
    {
        if (! $this->product->stock_tracking) {
            return true;
        }

        return $this->stock_quantity >= $qty;
    }

    public function scopeAvailable($query)
    {
        // Variants of non-tracking products are always orderable (spec §5.1).
        return $query->where('is_active', true)->where(function ($q) {
            $q->whereHas('product', fn ($p) => $p->where('stock_tracking', false))
                ->orWhere('stock_quantity', '>', 0);
        });
    }
}
