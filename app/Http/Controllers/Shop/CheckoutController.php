<?php

namespace App\Http\Controllers\Shop;

use App\Actions\Orders\CreateWhatsappOrder;
use App\Exceptions\OutOfStockException;
use App\Http\Controllers\Controller;
use App\Http\Requests\BuyNowRequest;
use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $carts) {}

    public function show(): View
    {
        return view('shop.checkout');
    }

    /**
     * The core flow (spec §8): validate → re-price from DB → create the
     * pending order + snapshot → persist message → redirect to thanks.
     */
    public function store(CheckoutRequest $request, CreateWhatsappOrder $createOrder)
    {
        $lines = $this->carts->current()?->items()->get()
            ->map(fn ($item) => [
                'product_id' => $item->product_id,
                'variant_id' => $item->variant_id,
                'quantity' => $item->quantity,
            ])->all() ?? [];

        if (count($lines) === 0) {
            return redirect()->route('cart.index', app()->getLocale())
                ->withErrors(['cart' => __('shop.checkout_empty')]);
        }

        try {
            $order = $createOrder->execute(
                customer: [
                    'name' => $validated = $request->input('customer_name'),
                    'phone' => $request->input('customer_phone'),
                    'city' => $request->input('customer_city'),
                    'address' => $request->input('customer_address'),
                    'notes' => $request->input('notes'),
                ],
                lines: array_values($lines),
                userId: Auth::id(),
            );
        } catch (OutOfStockException $e) {
            return back()->withInput()
                ->withErrors(['stock' => $e->getMessage()]);
        } catch (\InvalidArgumentException|Throwable $e) {
            report($e);

            return back()->withInput()
                ->withErrors(['cart' => __('common.error_try_again')]);
        }

        // Order saved — empty the cart and hand off to WhatsApp via /thanks.
        $this->carts->current()?->items()->delete();

        return redirect()
            ->route('order.thanks', [app()->getLocale(), $order->order_number])
            ->withCookie(cookie()->forever('rawnaq_locale', app()->getLocale()));
    }

    /**
     * "Buy now" bypasses the cart entirely (spec §8 entry #2).
     */
    public function buyNow(BuyNowRequest $request, CreateWhatsappOrder $createOrder)
    {
        try {
            $order = $createOrder->execute(
                customer: [
                    'name' => $request->input('customer_name'),
                    'phone' => $request->input('customer_phone'),
                    'city' => $request->input('customer_city'),
                    'address' => $request->input('customer_address'),
                    'notes' => $request->input('notes'),
                ],
                lines: [[
                    'product_id' => (int) $request->input('product_id'),
                    'variant_id' => $request->filled('variant_id') ? (int) $request->input('variant_id') : null,
                    'quantity' => max(1, min((int) $request->input('quantity', 1), 99)),
                ]],
                userId: Auth::id(),
            );
        } catch (OutOfStockException $e) {
            return back()->withInput()->withErrors(['stock' => $e->getMessage()]);
        }

        return redirect()->route('order.thanks', [app()->getLocale(), $order->order_number]);
    }
}
