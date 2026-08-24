<?php

namespace App\Actions\Orders;

use App\Exceptions\OutOfStockException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Services\WhatsappOrderService;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

/**
 * The heart of the store (spec §8):
 * 1. Re-validate + re-price everything server-side (never trust the client).
 * 2. Create Order + snapshot OrderItems with status=pending.
 * 3. Build + persist the WhatsApp message BEFORE any redirect.
 */
class CreateWhatsappOrder
{
    public function __construct(protected WhatsappOrderService $whatsapp) {}

    /**
     * @param  array{name:string, phone:string, city:?string, address:?string, notes:?string}  $customer
     * @param  array<int, array{product_id:int, variant_id:?int, quantity:int}>  $lines
     */
    public function execute(array $customer, array $lines, ?int $userId = null): Order
    {
        return DB::transaction(function () use ($customer, $lines, $userId) {
            $order = new Order([
                'user_id' => $userId,
                'customer_name' => $customer['name'],
                'customer_phone' => $customer['phone'],
                'customer_city' => $customer['city'],
                'customer_address' => $customer['address'],
                'notes' => $customer['notes'],
                'channel' => 'whatsapp',
                'status' => 'pending',
                'currency' => Setting::get('currency', 'SYP'),
                // Filled with the real rendered message right after save.
                'whatsapp_message' => '',
            ]);

            $subtotal = 0.0;
            $sequence = 1;

            foreach ($this->validatedLines($lines) as $line) {
                [$product, $variant, $quantity] = $line;

                $unitPrice = $variant ? $variant->effectivePrice() : $product->effectivePrice();
                $lineTotal = Money::multiply($unitPrice, $quantity);

                $primaryImage = $product->images()->orderByDesc('is_primary')->first();

                $order->items->push($item = new OrderItem([
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'product_name' => $product->getTranslation('name', app()->getLocale(), false)
                        ?: $product->getTranslation('name', 'ar', false),
                    'product_code' => $product->code,
                    'sku' => $variant?->sku,
                    'size_label' => $variant?->size?->label,
                    'color_name' => $variant?->color?->name,
                    'image_path' => $primaryImage?->path,
                    'unit_price' => Money::raw($unitPrice),
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]));

                // Final stock re-check before saving (spec §8/§15).
                if ($variant && $product->stock_tracking && $variant->stock_quantity < $quantity) {
                    throw new OutOfStockException($variant, $item);
                }

                $subtotal += (float) $lineTotal;
                $sequence++;
            }

            $order->subtotal = Money::raw($subtotal);
            $order->discount_total = '0.00';
            $order->shipping_total = '0.00'; // agreed on WhatsApp in v1 (spec §19-2)
            $order->grand_total = $order->subtotal;

            $order->order_number = $this->generateOrderNumber();
            $order->save();

            $order->items()->saveMany($order->items);

            // Persist the exact message that will be handed to WhatsApp.
            $order->whatsapp_message = $this->whatsapp->buildMessage($order);
            $order->save();

            return $order;
        });
    }

    /**
     * Re-price every line from DB state; quantities are clamped to stock.
     *
     * @return array<int, array{0: Product, 1: ?ProductVariant, 2: int}>
     */
    protected function validatedLines(array $lines): array
    {
        $validated = [];

        foreach ($lines as $line) {
            $product = Product::query()
                ->published()
                ->with(['variants.size', 'variants.color'])
                ->findOrFail($line['product_id']);

            $variant = null;
            if ($line['variant_id'] !== null) {
                $variant = $product->variants->firstWhere('id', (int) $line['variant_id']);
                abort_if($variant === null || ! $variant->is_active, 422, 'Invalid variant');
            } elseif ($product->variants()->where('is_active', true)->exists()) {
                abort(422, 'Variant required');
            }

            $quantity = max(1, min((int) $line['quantity'], 99));

            if ($variant && $product->stock_tracking) {
                $available = max(0, $variant->stock_quantity);
                $alreadyInBatch = collect($validated)
                    ->filter(fn ($l) => $l[1]?->id === $variant->id)
                    ->sum(fn ($l) => $l[2]);
                $quantity = min($quantity, max($available - $alreadyInBatch, 0));
                if ($quantity < 1) {
                    continue; // line dropped entirely when no stock left
                }
            }

            $validated[] = [$product, $variant, $quantity];
        }

        abort_if(count($validated) === 0, 422, 'No orderable lines');

        return $validated;
    }

    /** Format: ORD-Ymd-#### sequential per day (spec §5.3). */
    protected function generateOrderNumber(): string
    {
        $prefix = 'ORD-'.now()->format('Ymd').'-';

        return DB::transaction(function () use ($prefix) {
            DB::table('orders')->lockForUpdate()->count(); // serialize writers

            $lastToday = Order::withTrashed()
                ->where('order_number', 'LIKE', $prefix.'%')
                ->max('order_number');

            $seq = $lastToday
                ? ((int) substr((string) $lastToday, strlen($prefix))) + 1
                : 1;

            return sprintf('%s%04d', $prefix, $seq);
        });
    }
}
