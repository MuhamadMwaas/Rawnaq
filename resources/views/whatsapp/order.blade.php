{{ __('whatsapp.greeting') }}
{{ __('whatsapp.new_order') }}

{{ __('whatsapp.order_number') }}: {{ $order->order_number }}

━━━━━━━━━━━━
@foreach ($order->items as $i => $item)
{{ $i + 1 }}) {{ $item->product_name }}
   {{ __('whatsapp.code') }}: {{ $item->product_code }}
@if ($item->size_label || $item->color_name)
   @if ($item->size_label)
{{ __('shop.size') }}: {{ $item->size_label }}
   @endif
@if ($item->size_label && $item->color_name) | @endif
@if ($item->color_name)
{{ __('shop.color') }}: {{ $item->colorName() }}
@endif
@endif
   {{ __('shop.quantity') }}: {{ $item->quantity }} × {{ \App\Support\Money::format($item->unit_price) }} = {{ \App\Support\Money::format($item->line_total) }}

@endforeach
━━━━━━━━━━━━

{{ __('whatsapp.total') }}: {{ \App\Support\Money::format($order->grand_total) }}

{{ __('shop.full_name') }}: {{ $order->customer_name }}
{{ __('shop.phone_number') }}: {{ $order->customer_phone }}
@if ($order->customer_city)
{{ __('shop.city') }}: {{ $order->customer_city }}
@endif
@if ($order->customer_address)
{{ __('shop.address') }}: {{ $order->customer_address }}
@endif
@if ($order->notes)
{{ __('shop.notes') }}: {{ $order->notes }}
@endif

{{ __('whatsapp.order_link') }}: {{ route('order.thanks', ['locale' => app()->getLocale(), 'orderNumber' => $order->order_number]) }}
