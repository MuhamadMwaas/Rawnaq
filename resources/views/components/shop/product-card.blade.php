@php
    /** @var \App\Models\Product $product */
    $primary = $product->primaryImage();
    $alt = $product->images->count() > 1 ? $product->images->skip(1)->first() : null;
    $imgUrl = fn ($file) => $file ? $file->urlFile() : '/storage/img/product-01.svg';
    $onSale = $product->isOnSale();
    $outOfStock = ! $product->isInStock();
    $name = $product->getTranslation('name', app()->getLocale(), false)
        ?: $product->getTranslation('name', 'ar', false);
    $variant = $product->activeVariants->first();
@endphp

<article class="group relative" data-reveal>
    <div class="relative">
        <a href="{{ route('product.show', [app()->getLocale(), $product->slug]) }}" class="product-media">
            <img src="{{ $imgUrl($primary) }}" alt="{{ $primary?->alt[app()->getLocale()] ?? $primary?->alt['ar'] ?? $name }}"
                 width="600" height="800" loading="lazy"
                 @if ($alt) data-alt-src="{{ $imgUrl($alt) }}" @endif
                 class="img-main">
            @if ($alt)
                <img src="{{ $imgUrl($alt) }}" alt="" aria-hidden="true" width="600" height="800" loading="lazy" class="img-alt">
            @endif
        </a>

        @if ($outOfStock)
            <x-shop.badge variant="out">{{ __('shop.out_of_stock') }}</x-shop.badge>
        @elseif ($onSale && $product->discountPercent() > 0)
            <x-shop.badge variant="sale">{{ __('shop.discount', ['percent' => $product->discountPercent()]) }}</x-shop.badge>
        @elseif ($product->isNewArrival())
            <x-shop.badge variant="new">{{ __('shop.new') }}</x-shop.badge>
        @endif

        <button type="button" class="fav-btn" data-fav="{{ $product->id }}" aria-label="{{ __('shop.wishlist') }}: {{ $name }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
        </button>
    </div>

    <div class="pt-3">
        <p class="code-chip">{{ $product->code }}</p>
        <h3 class="mt-1.5 text-[15px] font-bold leading-snug">
            <a href="{{ route('product.show', [app()->getLocale(), $product->slug]) }}" class="transition-colors hover:text-sage">{{ $name }}</a>
        </h3>

        <div class="mt-1 flex items-baseline gap-2">
            <x-shop.price :price="$product->effectivePrice()" :old-price="$onSale ? $product->price : null"/>
        </div>

        {{-- إضافة للسلة: منتج بمتغيّرات متعددة يذهب لصفحة المنتج لاختيار مقاس/لون --}}
        @if (! $outOfStock)
            @if ($product->activeVariants->where('size_id')->count() > 1 || $product->activeVariants->pluck('color_id')->filter()->unique()->count() > 1)
                <a href="{{ route('product.show', [app()->getLocale(), $product->slug]) }}" class="card-cta">{{ __('shop.view_details') }}</a>
            @else
                <button type="button" class="card-cta" data-add-to-cart
                        data-id="{{ $product->id }}" data-variant="{{ $variant?->id }}"
                        data-name="{{ $name }}" data-code="{{ $product->code }}"
                        data-price="{{ (float) ($variant?->effectivePrice() ?? $product->effectivePrice()) }}"
                        data-img="{{ $imgUrl($primary) }}">
                    {{ __('shop.add_to_cart') }}
                </button>
            @endif
        @else
            <span class="card-cta pointer-events-none opacity-50">{{ __('shop.out_of_stock') }}</span>
        @endif
    </div>
</article>
