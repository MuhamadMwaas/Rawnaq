<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use App\Support\Money;
use Illuminate\Session\SessionManager;

/**
 * Session-backed cart for guests, user-backed cart once signed in (spec §9).
 * Line identity is (product_id, variant_id); adding an existing pair
 * increases quantity capped by available stock.
 */
class CartService
{
    public function __construct(protected SessionManager $sessions) {}

    /**
     * Resolve the active cart. Signed-in users always get their persistent
     * cart (created on first touch — must be saved or line inserts would
     * carry a null cart_id). Guests only get an existing session cart.
     */
    public function current(): ?Cart
    {
        $user = auth()->user();

        if ($user) {
            return Cart::query()->firstOrCreate(['user_id' => $user->id]);
        }

        return Cart::query()
            ->whereNull('user_id')
            ->where('session_id', $this->sessionId())
            ->first();
    }

    public function resolve(): Cart
    {
        return $this->current() ?? $this->create();
    }

    protected function create(): Cart
    {
        $user = auth()->user();

        return Cart::create([
            'user_id' => $user?->id,
            'session_id' => $user ? null : $this->sessionId(),
        ]);
    }

    /**
     * Merge the guest cart into the user cart at login (spec §9/§17-5).
     * Quantities are summed with a ceiling of available stock.
     */
    public function mergeGuestCart(User $user): void
    {
        $guestCart = Cart::query()
            ->whereNull('user_id')
            ->where('session_id', $this->sessionId())
            ->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::query()->firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $item) {
            $existing = $userCart->items()
                ->where('product_id', $item->product_id)
                ->where('variant_id', $item->variant_id)
                ->first();

            if ($existing) {
                $max = $this->maxQuantity($item->variant);
                $existing->update(['quantity' => min($existing->quantity + $item->quantity, max($max, 1))]);
            } else {
                $userCart->items()->create([
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                ]);
            }
        }

        $guestCart->delete();
    }

    public function totals(Cart $cart): array
    {
        $subtotal = '0.00';
        $count = 0;
        $issues = [];

        foreach ($cart->hydratedItems() as $item) {
            if (! $item->product || ($item->variant && ! $item->variant->is_active)) {
                continue;
            }
            $unit = $item->variant ? $item->variant->effectivePrice() : $item->product->effectivePrice();
            $subtotal = Money::raw((float) $subtotal + ((float) $unit) * $item->quantity);
            $count += $item->quantity;
        }

        return ['subtotal' => $subtotal, 'count' => $count, 'currency' => Setting::get('currency', 'SYP')];
    }

    public function maxQuantity(?ProductVariant $variant): int
    {
        if (! $variant || ! $variant->product || ! $variant->product->stock_tracking) {
            return 99;
        }

        return max(0, $variant->stock_quantity);
    }

    protected function sessionId(): string
    {
        // Feature tests bind 'cart.session' to a fixed id because the test
        // client does not maintain a real cookie jar between requests.
        if (app()->environment('testing') && app()->bound('cart.session')) {
            return (string) app()->make('cart.session');
        }

        return (string) session()->getId();
    }
}
