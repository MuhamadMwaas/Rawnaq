<?php

namespace App\Services;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Applies list-page filters from URL query params (spec §7):
 * ?categories=&styles=&sizes=&colors=&brands=&min_price=&max_price=
 * &in_stock=1&on_sale=1&sort=latest|price_asc|price_desc|best_selling
 */
class ProductFilterService
{
    public function apply(Builder $query, array $params): Builder
    {
        if (! empty($params['categories'])) {
            $ids = array_map('intval', explode(',', (string) $params['categories']));
            $query->whereIn('category_id', $ids);
        }

        if (! empty($params['styles'])) {
            $query->inStyles(array_map('intval', explode(',', (string) $params['styles'])));
        }

        if (! empty($params['sizes'])) {
            // Sizes arrive as labels (M,L,42) per spec example ?sizes=M,L.
            $labels = array_filter(explode(',', (string) $params['sizes']));
            if ($labels !== []) {
                $query->whereHas('variants', fn (Builder $v) => $v->whereHas('size', fn (Builder $s) => $s->whereIn('label', $labels)));
            }
        }

        if (! empty($params['colors'])) {
            $query->withColors(array_map('intval', explode(',', (string) $params['colors'])));
        }

        if (! empty($params['brands'])) {
            $query->whereIn('brand_id', array_map('intval', explode(',', (string) $params['brands'])));
        }

        if (isset($params['min_price'], $params['max_price']) && is_numeric($params['min_price']) && is_numeric($params['max_price'])) {
            $query->priceBetween((float) $params['min_price'], (float) $params['max_price']);
        }

        if (! empty($params['in_stock'])) {
            $query->where(function (Builder $q) {
                $q->where('stock_tracking', false)
                    ->orWhereHas('variants', fn (Builder $v) => $v->where('is_active', true)->where('stock_quantity', '>', 0));
            });
        }

        if (! empty($params['on_sale'])) {
            $query->onSale();
        }

        match ($params['sort'] ?? 'latest') {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'best_selling' => $query,
            default => $query->orderByDesc('published_at'),
        };

        return $query;
    }

    public function paginate(array $params, Builder $query): LengthAwarePaginator
    {
        /** @var LengthAwarePaginator $page */
        $page = $query
            ->with(['images', 'activeVariants.size', 'category.department'])
            ->when(($params['sort'] ?? '') === 'best_selling', function (Builder $q) {
                $q->bestSelling()->orderByDesc('sales_count');
            })
            ->paginate(24)
            ->withQueryString();

        return $page;
    }

    public static function hasAnyFilter(array $params): bool
    {
        foreach (['categories', 'styles', 'sizes', 'colors', 'brands', 'min_price', 'max_price', 'in_stock', 'on_sale', 'sort'] as $key) {
            if (! empty($params[$key])) {
                return true;
            }
        }

        return false;
    }
}
