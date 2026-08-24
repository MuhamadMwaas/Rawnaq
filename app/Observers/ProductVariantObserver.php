<?php

namespace App\Observers;

use App\Models\ProductVariant;

class ProductVariantObserver
{
    /**
     * SKU formula (spec §6): {product code}-{size}-{color code}
     * e.g. WDR-0142-M-BLK.
     */
    public function creating(ProductVariant $variant): void
    {
        if (filled($variant->sku)) {
            return;
        }

        $parts = [$variant->product?->code ?? 'P'];

        if ($variant->size_id) {
            $parts[] = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $variant->size?->label));
        }

        if ($variant->color_id && $variant->color?->code) {
            $parts[] = strtoupper($variant->color->code);
        }

        // Guarantee global uniqueness even for duplicate size+color combos.
        $sku = implode('-', $parts);
        $suffix = 2;
        while (ProductVariant::where('sku', $sku)->exists()) {
            $sku = implode('-', $parts).'-'.$suffix++;
        }

        $variant->sku = $sku;
    }
}
