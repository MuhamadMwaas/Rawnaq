<?php

namespace App\Actions\Cart;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Validation\ValidationException;

/**
 * Add a (product, variant) line to the active cart. Stock is validated
 * server-side at every add (spec §9/§15) — the client never decides.
 */
class AddItemToCart
{
    public function __construct(protected CartService $carts) {}

    /**
     * @throws ValidationException
     */
    public function execute(int $productId, ?int $variantId, int $quantity = 1): void
    {
        $quantity = max(1, min($quantity, 99));

        $product = Product::published()
            ->with('variants')
            ->findOrFail($productId);

        $variant = null;
        if ($variantId !== null) {
            $variant = $product->variants->firstWhere('id', $variantId);
            if (! $variant || ! $variant->is_active) {
                throw ValidationException::withMessages([
                    'variant_id' => __('shop.product_not_found'),
                ]);
            }
        }

        // Products with variants require an explicit variant pick.
        if ($variant === null && $product->variants()->where('is_active', true)->exists()) {
            throw ValidationException::withMessages([
                'variant_id' => __('shop.select_options'),
            ]);
        }

        $cart = $this->carts->resolve();

        $existing = $cart->items()
            ->where('product_id', $product->id)
            ->when($variant, fn ($q) => $q->where('variant_id', $variant->id),
                fn ($q) => $q->whereNull('variant_id'))
            ->first();

        $requested = ($existing?->quantity ?? 0) + $quantity;
        $max = $this->carts->maxQuantity($variant);

        if ($product->stock_tracking && $requested > $max) {
            throw ValidationException::withMessages([
                'quantity' => trans_choice('shop.stock_limited_line', $max, ['count' => max($max, 0)]),
            ]);
        }

        if ($existing) {
            $existing->update(['quantity' => min($requested, 99)]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'quantity' => min($quantity, $product->stock_tracking ? max($max, 1) : 99),
            ]);
        }
    }
}
