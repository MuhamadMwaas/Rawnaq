<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(string $locale, string $slug): View
    {
        $product = Product::published()
            ->with([
                'department', 'category', 'brand', 'styles',
                'variants' => fn ($q) => $q->where('is_active', true),
                'variants.size', 'variants.color',
                'images',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        // Aggregated view counter (spec §5.1).
        $product->incrementViews();

        $sizes = $this->buildSizeMatrix($product);
        $colors = $this->buildColorSwatches($product);

        $related = Product::published()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->with(['images', 'activeVariants.size'])
            ->limit(8)
            ->get();

        return view('shop.product', [
            'product' => $product,
            'sizeMatrix' => $sizes,
            'colorSwatches' => $colors,
            'related' => $related,
        ]);
    }

    /** JSON: rendered product cards for wishlist ids (guest localStorage). */
    public function byIds(Request $request): JsonResponse
    {
        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($v) => (int) $v)->filter()->unique()->take(60)->values();

        if ($ids->isEmpty()) {
            return response()->json([]);
        }

        $products = Product::published()
            ->whereIn('id', $ids)
            ->with(['images', 'activeVariants.size'])
            ->get()
            ->sortByDesc(fn ($p) => array_search($p->id, $ids->all()) ?: 0);

        return response()->json(
            $products->values()->map(fn ($product) => view('components.shop.product-card', ['product' => $product])->render())->all()
        );
    }

    /**
     * Size options per selected size group with availability + the variant id
     * that backs each box (first available color) — spec §7: out-of-stock
     * sizes render disabled, not hidden.
     */
    protected function buildSizeMatrix(Product $product): array
    {
        if (! $product->stock_tracking) {
            return [];
        }

        $variants = $product->variants->filter->is_active;
        $sizes = $variants->pluck('size')->filter()->unique('id');

        return $sizes->sortBy(fn ($s) => [$s->group->value, $s->sort_order])->values()
            ->map(function ($size) use ($variants) {
                $forSize = $variants->where('size_id', $size->id);
                $stock = (int) $forSize->sum('stock_quantity');
                $firstVariant = $forSize->firstWhere('stock_quantity', '>', 0) ?? $forSize->first();

                return [
                    'id' => $size->id,
                    'label' => $size->label === 'OS' ? __('shop.one_size_label') : $size->label,
                    'display_label' => $size->label === 'OS' ? __('shop.one_size_label') : $size->label,
                    'out' => $stock <= 0,
                    'variant_id' => $firstVariant?->id,
                ];
            })->all();
    }

    /** Color swatches with an image to swap into the gallery. */
    protected function buildColorSwatches(Product $product): array
    {
        $images = $product->images;

        return $product->variants
            ->map(fn ($v) => $v->color)->filter()->unique('id')
            ->values()
            ->map(function ($color, $i) use ($images) {
                $imageForColor = $images->firstWhere('color_id', $color->id);

                return [
                    'id' => $color->id,
                    'name' => $color->getTranslation('name', app()->getLocale(), false)
                        ?: $color->getTranslation('name', 'ar', false),
                    'hex' => $color->hex,
                    'img' => $imageForColor?->urlFile() ?? '',
                ];
            })->all();
    }
}
