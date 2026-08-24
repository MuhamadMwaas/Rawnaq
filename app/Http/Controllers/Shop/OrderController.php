<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class OrderController extends Controller
{
    /**
     * The WhatsApp handoff endpoint (spec §8): marks the message as opened
     * and 302s straight to wa.me. The order was already saved at checkout.
     */
    public function whatsapp(string $locale, string $orderNumber): RedirectResponse
    {
        /** @var Order|null $order */
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->where(function ($q) {
                // Guests may only follow their own just-created session order.
                if (! auth()->check()) {
                    $q->whereNull('user_id');
                }
            })
            ->firstOrFail();

        $order->markWhatsappOpened();

        return redirect()->away($order->whatsappUrl());
    }

    public function thanks(string $locale, string $orderNumber): View
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        return view('shop.order-thanks', [
            'order' => $order,
            'whatsappUrl' => $order->whatsappUrl(),
        ]);
    }
}
