<?php

namespace App\Observers;

use App\Actions\Products\GenerateProductCode;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    /**
     * Codes are generated once (on create) and are immutable afterwards
     * (spec §6). Storefront caches are invalidated on any change.
     */
    public function creating(Product $product): void
    {
        if (blank($product->code)) {
            $product->code = app(GenerateProductCode::class)->execute($product);
        }
    }

    public function saved(Product $product): void
    {
        self::flushStorefrontCache();
    }

    public function deleted(Product $product): void
    {
        self::flushStorefrontCache();
    }

    public static function flushStorefrontCache(): void
    {
        Cache::forget('rawnaq.home.featured');
        Cache::forget('rawnaq.home.new');
        Cache::forget('rawnaq.catalog.tree');
    }
}
