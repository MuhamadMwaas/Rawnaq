<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class CartController extends Controller
{
    /** The cart page is rendered by JS from the API state (template §6). */
    public function index(): View
    {
        return view('shop.cart');
    }
}
