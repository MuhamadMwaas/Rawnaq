<?php

namespace App\Models;

use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'customer_name', 'customer_phone',
        'customer_city', 'customer_address', 'notes',
        'channel', 'status',
        'subtotal', 'discount_total', 'shipping_total', 'grand_total', 'currency',
        'whatsapp_message', 'whatsapp_opened_at', 'confirmed_at', 'cancelled_at',
        'cancel_reason', 'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'channel' => OrderChannel::class,
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'shipping_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'whatsapp_opened_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Business logic (state machine, spec §5.3)
    |--------------------------------------------------------------------------
    */

    public function markConfirmed(): void
    {
        if ($this->status !== OrderStatus::Pending) {
            throw new \DomainException('Only pending orders can be confirmed.');
        }

        // Confirmation deducts variant stock (spec §8 + §10).
        foreach ($this->items as $item) {
            if ($item->variant_id && ($variant = ProductVariant::find($item->variant_id))) {
                $variant->decrement('stock_quantity', $item->quantity);
            }
        }

        $this->forceFill([
            'status' => OrderStatus::Confirmed,
            'confirmed_at' => now(),
        ])->save();
    }

    public function markShipped(): void
    {
        if ($this->status !== OrderStatus::Confirmed) {
            throw new \DomainException('Only confirmed orders can be shipped.');
        }

        $this->forceFill(['status' => OrderStatus::Shipped])->save();
    }

    public function markDelivered(): void
    {
        if (! in_array($this->status, [OrderStatus::Confirmed, OrderStatus::Shipped], true)) {
            throw new \DomainException('Only confirmed or shipped orders can be delivered.');
        }

        $this->forceFill(['status' => OrderStatus::Delivered])->save();
    }

    public function markCancelled(string $reason): void
    {
        if ($this->status === OrderStatus::Cancelled) {
            return;
        }

        if ($this->status === OrderStatus::Pending) {
            // Nothing to restore: stock was never deducted for pending orders.
        }

        $this->forceFill([
            'status' => OrderStatus::Cancelled,
            'cancelled_at' => now(),
            'cancel_reason' => $reason,
        ])->save();
    }

    /** wa.me deep link built from the saved message (never from request data). */
    public function whatsappUrl(): string
    {
        $number = preg_replace('/\D+/', '', Setting::get('whatsapp_number', ''));
        $message = rawurlencode($this->whatsapp_message);

        return "https://wa.me/{$number}?text={$message}";
    }

    public function markWhatsappOpened(): void
    {
        if ($this->whatsapp_opened_at === null) {
            $this->forceFill(['whatsapp_opened_at' => now()])->saveQuietly();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', [OrderStatus::Cancelled]);
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }
}
