<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Department;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * The "Elegance" homepage (design ref): icon category rail, featured
     * collections, best sellers on forest band, top-discount promos.
     */
    public function index(): View
    {
        // 6 icon cards across departments (dress, abaya, sport, shirts, bags, gifts...)
        $categories = Department::active()->ordered()
            ->with(['rootCategories' => fn ($q) => $q->active()->orderBy('sort_order')->with('department')])
            ->get()
            ->flatMap->rootCategories
            ->take(6)
            ->values();

        // 3 featured collection cards, curated order.
        $slugs = ['gifts', 'offers', 'new-arrivals'];
        $collections = Collection::active()
            ->whereIn('slug', $slugs)
            ->get()
            ->sortBy(fn (Collection $c) => array_search($c->slug, $slugs))
            ->values();

        $collectionImages = [
            'gifts' => 'gift-01.svg',
            'offers' => 'banner-gifts.svg',
            'new-arrivals' => 'editorial-new.svg',
            'best-sellers' => 'banner-sport.svg',
        ];

        // Best sellers: featured first, topped up with latest published.
        $bestSellers = Product::published()
            ->featured()
            ->with(['images', 'category.department'])
            ->limit(4)
            ->get();

        if ($bestSellers->count() < 4) {
            $bestSellers = $bestSellers->merge(
                Product::published()
                    ->whereNotIn('id', $bestSellers->pluck('id'))
                    ->with(['images', 'category.department'])
                    ->latest('published_at')
                    ->limit(4 - $bestSellers->count())
                    ->get()
            );
        }

        // Promo cards: deepest discounts first.
        $offers = Product::published()
            ->onSale()
            ->with(['category', 'images'])
            ->get()
            ->sortByDesc(fn (Product $p) => $p->discountPercent())
            ->take(4)
            ->values();

        return view('shop.home', [
            'categories' => $categories,
            'collections' => $collections,
            'collectionImages' => $collectionImages,
            'bestSellers' => $bestSellers,
            'offers' => $offers,
        ]);
    }
}
