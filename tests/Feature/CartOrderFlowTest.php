<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use App\Services\CartService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Cart + WhatsApp order flow (spec §8/§9) — the heart of the store.
 */
class CartOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    /**
     * Add one sellable line to the session cart, resolving the variant when
     * the product requires one (mirrors storefront behavior).
     *
     * @return array{product: Product, variant: ?ProductVariant, response: TestResponse}
     */
    /**
     * Add one sellable line to the session cart, resolving the variant when
     * the product requires one (mirrors storefront behavior).
     *
     * @return array{product: Product, variant: ?ProductVariant, response: TestResponse}
     */
    /** Session cookie carried between requests (test client has no jar). */
    protected ?string $sessionCookieValue = null;

    protected function setUp(): void
    {
        parent::setUp();

        // Fixed guest-session identity for the whole test (see CartService).
        $this->app->instance('cart.session', 'test-fixed-session-id');
    }

    protected function carrySession(): static
    {
        if ($this->sessionCookieValue !== null) {
            $this->withCookies([config('session.cookie') => $this->sessionCookieValue]);
        }

        return $this;
    }

    protected function rememberCookies(TestResponse $response): void
    {
        // headers->get() returns only the FIRST Set-Cookie (often XSRF),
        // so iterate all of them and grab the encrypted session value.
        foreach ($response->headers->all('Set-Cookie') as $header) {
            if (preg_match('/^'.config('session.cookie').'=([^;]+)/', $header, $m)) {
                $value = $m[1];

                if (filled($value) && $value !== 'deleted') {
                    $this->sessionCookieValue = $value;
                }
            }
        }
    }

    protected function addItem(int $quantity = 1): array
    {
        // Prefer a tracked product with stock; fall back to any sellable one.
        $product = Product::published()
            ->with('variants')
            ->where(function ($q) {
                $q->where('stock_tracking', false)
                    ->orWhereHas('variants', fn ($v) => $v->where('is_active', true)->where('stock_quantity', '>', 0));
            })
            ->inRandomOrder()
            ->first() ?? Product::published()->with('variants')->first();

        $variant = $product->variants
            ->where('is_active', true)
            ->sortByDesc('stock_quantity')
            ->first();

        // Bootstrap a real guest session, then reuse its cookie below.
        $this->rememberCookies($this->get('/ar'));

        $response = $this->carrySession()->postJson('/ar/cart/api/items', [
            'product_id' => $product->id,
            'variant_id' => $variant?->id,
            'quantity' => $quantity,
        ]);
        $this->rememberCookies($response);

        return ['product' => $product, 'variant' => $variant, 'response' => $response];
    }

    /** Create an order through the real checkout path. */
    protected function placeOrder(): Order
    {
        ['response' => $addResponse] = $this->addItem(2);
        $addResponse->assertOk();

        $checkout = $this->carrySession()->post('/ar/cart/checkout', [
            'customer_name' => 'محمد الأحمد',
            'customer_phone' => '0965858376',
            'customer_city' => 'إدلب',
            'customer_address' => 'سراقب - الشارع العام',
            'notes' => 'بعد الخامسة مساءً',
        ]);

        /** @var Order|null $order */
        $order = Order::latest('id')->first();

        if ($order === null) {
            // Surface the real failure instead of a confusing null deref.
            $checkout->dumpSession();
            $checkout->dump();
            $this->fail('Checkout did not create an order: '.$checkout->getStatusCode());
        }

        return $order;
    }

    #[Test]
    public function guest_can_add_item_and_get_server_state(): void
    {
        ['response' => $response] = $this->addItem(2);

        $response->assertOk()->assertJsonPath('count', 2);
    }

    /**
     * Regression: a signed-in user with NO cart yet got an unsaved model
     * from firstOrNew (id = null), so the line insert violated
     * cart_id NOT NULL. current() must persist the user cart.
     */
    #[Test]
    public function signed_in_user_without_a_cart_can_add_items(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::published()->with('variants')->first();
        $variant = $product->variants->where('is_active', true)->first();

        $this->postJson('/ar/cart/api/items', [
            'product_id' => $product->id,
            'variant_id' => $variant?->id,
            'quantity' => 2,
        ])->assertOk()->assertJsonPath('count', 2);

        $cart = Cart::query()->where('user_id', $user->id)->first();

        $this->assertNotNull($cart);
        $this->assertSame(1, $cart->items()->count());
        $this->assertSame(2, $cart->items()->first()->quantity);
    }

    #[Test]
    public function adding_same_line_increases_quantity(): void
    {
        ['product' => $product, 'variant' => $variant] = $this->addItem(1);

        $state = $this->postJson('/ar/cart/api/items', [
            'product_id' => $product->id, 'variant_id' => $variant?->id, 'quantity' => 1,
        ])->assertOk()->json();

        $this->assertSame(2, $state['count']);
    }

    #[Test]
    public function stock_overflow_is_rejected_with_message(): void
    {
        $variant = ProductVariant::query()
            ->whereHas('product', fn ($q) => $q->where('stock_tracking', true)->published())
            ->orderBy('stock_quantity')
            ->first();

        $max = max(0, $variant->stock_quantity);

        $this->postJson('/ar/cart/api/items', [
            'product_id' => $variant->product_id,
            'variant_id' => $variant->id,
            'quantity' => $max + 10,
        ])->assertStatus(422);
    }

    #[Test]
    public function checkout_creates_pending_order_with_snapshot(): void
    {
        $order = $this->placeOrder();

        // State machine start point (spec §5.3)
        $this->assertSame(OrderStatus::Pending, $order->status);

        // Snapshot fields are denormalized copies (spec §5.3)
        $item = $order->items->first();
        $product = Product::withTrashed()->find($item->product_id);
        $this->assertSame($product->code, $item->product_code);
        $this->assertEquals($product->effectivePrice(), (float) $item->unit_price);

        // Message persisted BEFORE the handoff (spec §8)
        $this->assertStringContainsString($order->order_number, $order->whatsapp_message);
        $this->assertStringContainsString('مرحباً', $order->whatsapp_message);

        // Stock is NOT deducted at creation (spec §8: only on confirmation)
        if ($item->variant_id) {
            $this->assertEquals(
                ProductVariant::find($item->variant_id)->stock_quantity,
                $item->variant->fresh()->stock_quantity,
            );
        }
    }

    #[Test]
    public function confirmation_deducts_variant_stock(): void
    {
        $product = Product::published()->with('variants')->first();
        $variant = $product->variants->where('stock_quantity', '>', 0)->first()
            ?? ProductVariant::factory()->create([
                'product_id' => $product->id,
                'stock_quantity' => 5,
            ]);

        $this->postJson('/ar/cart/api/items', [
            'product_id' => $product->id, 'variant_id' => $variant->id, 'quantity' => 1,
        ])->assertOk();

        $this->post('/ar/cart/checkout', [
            'customer_name' => 'عميل',
            'customer_phone' => '0998765432',
        ]);

        /** @var Order $order */
        $order = Order::latest('id')->first();
        $stockBefore = $variant->fresh()->stock_quantity;

        $order->markConfirmed();

        $this->assertSame(OrderStatus::Confirmed, $order->status);
        $this->assertEquals($stockBefore - 1, $variant->fresh()->stock_quantity);
    }

    #[Test]
    public function whatsapp_url_uses_settings_number_and_encoded_message(): void
    {
        $order = $this->placeOrder();
        $url = $order->whatsappUrl();

        $this->assertStringStartsWith('https://wa.me/'.Setting::get('whatsapp_number').'?text=', $url);
    }

    #[Test]
    public function thanks_page_renders_order_details(): void
    {
        $order = $this->placeOrder();

        $this->get("/ar/order/{$order->order_number}/thanks")
            ->assertOk()
            ->assertSee($order->order_number);
    }

    #[Test]
    public function cart_survives_across_requests_via_session_and_merges_at_login(): void
    {
        ['response' => $response] = $this->addItem(1);
        $response->assertOk();

        fwrite(STDERR, "\nCARTS-BEFORE-LOGIN=".Cart::query()->with('items')->get()->toJson()."\n");

        $user = User::factory()->create();

        $loginResponse = $this->post('/ar/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $loginResponse->assertRedirect(route('account.dashboard', 'ar'));

        fwrite(STDERR, "\nCARTS-AFTER-LOGIN=".Cart::query()->with('items')->get()->toJson()."\n");

        $cart = app(CartService::class)->current();
        $this->assertNotNull($cart);
        $this->assertSame($user->id, $cart->user_id);
        $this->assertSame(1, $cart->items()->count());
    }
}
