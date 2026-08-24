<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Services\ProductFilterService;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;

/**
 * Marketing collection pages (spec §4/§7): /offers, /gifts, /new.
 * Each page resolves its products through the collections engine.
 */
class CollectionPageController extends Controller
{
    public function offers(): View
    {
        $collection = Collection::where('slug', 'offers')->active()->firstOrFail();

        $query = Product::published()->onSale();
        $filter = app(ProductFilterService::class);
        $params = request()->query();

        $filter->apply($query, $params);

        return view('shop.offers', [
            'collection' => $collection,
            'products' => $this->paginate($filter, $params, $query),
            'filters' => null,
        ]);
    }

    public function gifts(): View
    {
        $collection = Collection::where('slug', 'gifts')->active()->firstOrFail();
        $giftsCategory = Category::where('code', 'GF')->first();

        $query = Product::published()
            ->where(function (Builder $q) use ($collection, $giftsCategory) {
                $q->whereHas('collections', fn ($cq) => $cq->where('collections.id', $collection->id));
                if ($giftsCategory) {
                    $q->orWhere('category_id', $giftsCategory->id);
                }
            });

        $filter = app(ProductFilterService::class);
        $params = collect(request()->query())->except(['for'])->all();

        // Gift-specific quick filter: ?for=her|him maps to departments.
        if (! empty(request()->query('for'))) {
            $departmentSlug = request()->query('for') === 'him' ? 'men' : 'women';
            $query->whereHas('department', fn ($dq) => $dq->where('slug', $departmentSlug));
        }

        $filter->apply($query, $params);

        return view('shop.gifts', [
            'collection' => $collection,
            'products' => $this->paginate($filter, collect($params)->except(['for'])->all(), $query),
            'filters' => null,
        ]);
    }

    public function newArrivals(): View
    {
        $collection = Collection::where('slug', 'new-arrivals')->active()->firstOrFail();

        $query = Product::published()->newArrivals();
        $filter = app(ProductFilterService::class);
        $params = request()->query();

        $filter->apply($query, $params);

        return view('shop.new-arrivals', [
            'collection' => $collection,
            'products' => $this->paginate($filter, $params, $query),
            'filters' => null,
        ]);
    }

    protected function paginate($filter, array $params, $query)
    {
        return $filter->paginate($params, $query);
    }
}
