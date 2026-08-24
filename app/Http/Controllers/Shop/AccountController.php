<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class AccountController extends Controller
{
    public function dashboard(): View
    {
        $user = auth()->user();

        $latestOrder = $user->orders()->with('items')->latest()->first();
        $ordersCount = $user->orders()->count();

        return view('shop.account', [
            'user' => $user,
            'latestOrder' => $latestOrder,
            'ordersCount' => $ordersCount,
        ]);
    }

    public function orders(): View
    {
        $orders = auth()->user()->orders()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('shop.account-orders', [
            'orders' => $orders,
        ]);
    }
}
