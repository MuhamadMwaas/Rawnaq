<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class SearchController extends Controller
{
    public function index(): View
    {
        $term = trim((string) request()->query('q', ''));

        $products = collect();

        if ($term !== '') {
            $products = Product::published()
                ->search($term)
                ->with(['images', 'activeVariants.size'])
                ->orderByDesc('published_at')
                ->limit(48)
                ->get();
        }

        return view('shop.search', [
            'term' => $term,
            'products' => $products,
        ]);
    }
}
