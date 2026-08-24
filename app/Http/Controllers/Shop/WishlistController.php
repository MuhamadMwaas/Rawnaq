<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(protected CartService $carts) {}

    public function index(): View
    {
        $products = collect();

        if (auth()->check()) {
            $products = auth()->user()->wishlists()
                ->with(['product.images', 'product.activeVariants.size'])
                ->get()
                ->pluck('product')
                ->filter(fn ($p) => $p !== null);
        }
        // Guests render from localStorage via JS; the page shows an empty
        // state that JS replaces with saved cards when ids exist.

        return view('shop.wishlist', [
            'products' => $products,
            'serverIds' => auth()->check()
                ? auth()->user()->wishlists()->pluck('product_id')->toJson()
                : '[]',
        ]);
    }

    /** Mirrors the guest localStorage wishlist into the DB at login. */
    public function sync(Request $request): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['status' => 'guest']);
        }

        $validated = $request->validate([
            'product_ids' => ['present', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ]);

        auth()->user()->wishlists()->delete();

        foreach (array_unique($validated['product_ids']) as $productId) {
            auth()->user()->wishlists()->create(['product_id' => $productId]);
        }

        return response()->json(['status' => 'synced', 'count' => count($validated['product_ids'])]);
    }
}
