<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use App\Support\Money;
use Illuminate\Support\Facades\View;

/**
 * Builds the WhatsApp message from a Blade text template (spec §8 executive
 * note) and the wa.me deep link. The number comes from settings with digits
 * only + country code, no plus sign.
 */
class WhatsappOrderService
{
    public const MAX_URL_LENGTH = 1500;

    public function buildMessage(Order $order): string
    {
        $message = trim(View::make('whatsapp.order', ['order' => $order])->render());

        if ($this->isTooLong($message)) {
            return $this->buildShortMessage($order);
        }

        return $message;
    }

    /** Encoded URL over ~1500 chars → short message with order link (spec §8). */
    public function isTooLong(string $message): bool
    {
        return mb_strlen(rawurlencode($message)) > self::MAX_URL_LENGTH;
    }

    public function buildUrl(Order $order): string
    {
        $number = preg_replace('/\D+/', '', (string) Setting::get('whatsapp_number', ''));

        return 'https://wa.me/'.$number.'?text='.rawurlencode($order->whatsapp_message);
    }

    public function buildOrderPageUrl(Order $order): string
    {
        return route('order.thanks', ['locale' => app()->getLocale(), 'orderNumber' => $order->order_number]);
    }

    protected function buildShortMessage(Order $order): string
    {
        $itemsCount = (int) $order->items()->sum('quantity');

        $message = __('whatsapp.short_message', [
            'number' => $order->order_number,
            'count' => $itemsCount,
            'total' => Money::format($order->grand_total),
        ])."\n".$this->buildOrderPageUrl($order);

        // If even the short one is too long, drop the link tail gracefully.
        return $this->isTooLong($message) ? substr($message, 0, 900) : $message;
    }
}
