<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Immutable snapshot of a purchased line (spec §5.3). Old orders must stay
 * readable even when products/variants are renamed or deleted afterwards.
 */
class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'variant_id',
        'product_name', 'product_code', 'sku',
        'size_label', 'color_name', 'image_path',
        'unit_price', 'quantity', 'line_total',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    /** color_name stores {"ar": "...", "en": "..."} — resolve for current locale. */
    public function colorName(): ?string
    {
        if ($this->color_name === null) {
            return null;
        }

        $decoded = is_string($this->color_name)
            ? (json_decode($this->color_name, true) ?? ['ar' => $this->color_name])
            : $this->color_name;

        return $decoded[app()->getLocale()] ?? $decoded['ar'] ?? reset($decoded) ?: null;
    }
}
