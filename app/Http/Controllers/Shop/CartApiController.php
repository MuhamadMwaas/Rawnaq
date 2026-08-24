<?php

namespace App\Http\Controllers\Shop;

use App\Actions\Cart\AddItemToCart;
use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * JSON endpoints powering the header badge / mini cart / cart page.
 * The vanilla JS keeps the template's data-* contracts; this is its backend.
 */
class CartApiController extends Controller
{
    public function __construct(protected CartService $carts, protected AddItemToCart $addItem) {}

    public function index(): JsonResponse
    {
        return response()->json($this->state());
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $this->addItem->execute(
                (int) $validated['product_id'],
                isset($validated['variant_id']) ? (int) $validated['variant_id'] : null,
                (int) $validated['quantity'],
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first(),
                'errors' => $e->errors(),
            ], 422);
        }

        return response()->json($this->state());
    }

    public function update(Request $request, int $item): JsonResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        $cart = $this->carts->current();

        if (! $cart || ! ($line = $cart->items()->find($item))) {
            return response()->json(['message' => __('shop.item_removed')], 404);
        }

        $max = $this->carts->maxQuantity($line->variant);
        if ($line->product?->stock_tracking && $validated['quantity'] > max($max, 1)) {
            return response()->json([
                'message' => __('shop.stock_limited_line', ['count' => $max]),
            ], 422);
        }

        $line->update(['quantity' => min((int) $validated['quantity'], 99)]);

        return response()->json($this->state());
    }

    public function destroy(int $item): JsonResponse
    {
        $cart = $this->carts->current();
        $cart?->items()->whereKey($item)->delete();

        return response()->json($this->state());
    }

    /**
     * Full client state: items with render metadata + totals. Prices always
     * come from the server — never trusted from JS state (spec §15).
     */
    protected function state(): array
    {
        $cart = $this->carts->current();

        if (! $cart) {
            return [
                'items' => [],
                'count' => 0,
                'subtotal' => 0,
                'currency_label' => __('shop.currency'),
            ];
        }

        $items = [];
        foreach ($cart->hydratedItems() as $item) {
            if (! $item->product || ($item->variant && ! $item->variant->is_active)) {
                continue; // product removed/deactivated since being added
            }

            $unit = $item->variant
                ? $item->variant->effectivePrice()
                : $item->product->effectivePrice();

            $primary = $item->product->primaryImage();

            $items[] = [
                'item_id' => $item->id,
                'id' => $item->id,
                'product_id' => $item->product_id,
                'slug' => $item->product->slug,
                'name' => $item->product->getTranslation('name', app()->getLocale(), false)
                    ?: $item->product->getTranslation('name', 'ar', false),
                'code' => $item->product->code,
                'price' => (float) $unit,
                'img' => $primary?->urlFile() ?? '/storage/img/product-01.svg',
                'size' => $item->variant?->size?->label === 'OS'
                    ? __('shop.one_size_label')
                    : $item->variant?->size?->label,
                'color' => $item->variant?->color?->getTranslation('name', app()->getLocale(), false),
                'qty' => $item->quantity,
                'max_qty' => $item->variant ? max(1, $this->carts->maxQuantity($item->variant)) : 99,
            ];
        }

        $totals = $this->carts->totals($cart);

        return [
            'items' => $items,
            'count' => $totals['count'],
            'subtotal' => (float) $totals['subtotal'],
            'currency_label' => __('shop.currency'),
        ];
    }
}
