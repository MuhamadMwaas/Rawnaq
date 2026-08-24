@props(['value' => 1, 'id' => 'qty-input'])

<span class="qty" {{ $attributes }}>
    <button type="button" data-qty-step="#{{ $id }}" data-delta="-1" aria-label="-">−</button>
    <input id="{{ $id }}" type="number" value="{{ $value }}" min="1" max="99" inputmode="numeric" aria-label="{{ __('shop.quantity') }}">
    <button type="button" data-qty-step="#{{ $id }}" data-delta="1" aria-label="+">+</button>
</span>
