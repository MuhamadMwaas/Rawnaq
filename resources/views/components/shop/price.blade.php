@props(['price', 'oldPrice' => null])

<span class="font-extrabold {{ $oldPrice ? 'text-sale' : '' }}">{{ \App\Support\Money::format($price) }}</span>
@if ($oldPrice)
    <s class="price-old">{{ \App\Support\Money::format($oldPrice) }}</s>
@endif
