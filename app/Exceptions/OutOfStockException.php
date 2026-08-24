<?php

namespace App\Exceptions;

use App\Models\OrderItem;
use App\Models\ProductVariant;

/**
 * Raised when the final server-side stock re-check fails during order
 * creation (spec §8). Carries the offending line so the cart UI can show
 * a per-line message instead of silently adjusting quantities (spec §9).
 */
class OutOfStockException extends \RuntimeException
{
    public function __construct(
        public readonly ProductVariant $variant,
        public readonly ?OrderItem $item = null,
    ) {
        parent::__construct(__('shop.stock_limited_line', ['count' => max(0, $variant->stock_quantity)]));
    }
}
