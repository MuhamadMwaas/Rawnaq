<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function show(string $locale, string $slug): View
    {
        $page = Page::where('slug', $slug)->active()->firstOrFail();

        $pages = Page::active()->orderBy('id')->get(['slug']);

        return view('shop.page', [
            'page' => $page,
            'pages' => $pages,
        ]);
    }
}
