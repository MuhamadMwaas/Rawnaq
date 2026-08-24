@extends('layouts.shop')

@section('title', $product->getTranslation('name', app()->getLocale()) . ' (' . $product->code . ') | ' . __('shop.brand'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->getTranslation('short_description', app()->getLocale(), false) ?: $product->getTranslation('description', app()->getLocale(), false) ?: ''), 150))
@section('canonical', url()->current())

@php
    $primary = $product->primaryImage();
    $imgUrl = fn ($file) => $file ? $file->urlFile() : '/storage/img/product-01.svg';
    $mainImage = $imgUrl($primary);
    $onSale = $product->isOnSale();
    $productName = $product->getTranslation('name', app()->getLocale(), false)
        ?: $product->getTranslation('name', 'ar', false);
    $hasSizes = collect($sizeMatrix)->isNotEmpty();
    $waNumber = \App\Models\Setting::get('whatsapp_number', '');
    $askUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(__('whatsapp.ask_about', ['code' => $product->code, 'url' => url()->current()]));
@endphp

@push('head')
    {{-- JSON-LD Product (spec §14) --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $productName,
        'sku' => $product->code,
        'image' => [$mainImage],
        'description' => \Illuminate\Support\Str::limit(strip_tags((string) $product->getTranslation('description', app()->getLocale(), false)), 300),
        'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand->getTranslation('name', app()->getLocale())] : null,
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => \App\Models\Setting::get('currency', 'SYP'),
            'price' => (float) $product->effectivePrice(),
            'availability' => 'https://schema.org/' . ($product->isInStock() ? 'InStock' : 'OutOfStock'),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush

@section('content')
    <main class="container-site pb-16">
        {{-- مسار التنقل --}}
        <nav class="breadcrumb pt-6" aria-label="{{ __('shop.main_navigation') }}">
            <a href="{{ route('home', app()->getLocale()) }}">{{ __('shop.brand') }}</a>
            <span class="sep">/</span>
            <a href="{{ route('department.show', [app()->getLocale(), $product->department->slug]) }}">{{ $product->department->name }}</a>
            <span class="sep">/</span>
            <a href="{{ route('category.show', [app()->getLocale(), $product->department->slug, $product->category->slug]) }}">{{ $product->category->name }}</a>
        </nav>

        {{-- ===================== المنتج ===================== --}}
        <div class="mt-6 grid gap-10 lg:grid-cols-2 lg:gap-14">
            {{-- المعرض --}}
            <section aria-label="{{ __('shop.description') }}">
                <div class="overflow-hidden rounded-panel bg-sage-mist shadow-soft">
                    <img id="gallery-main" src="{{ $mainImage }}" alt="{{ $primary?->alt[app()->getLocale()] ?? $productName }}"
                         width="600" height="800" fetchpriority="high" class="aspect-[3/4] w-full object-cover">
                </div>
                <div class="mt-3 flex gap-3 overflow-x-auto no-scrollbar" role="list">
                    @foreach ($product->images as $i => $image)
                        <button type="button" data-gallery-thumb data-full="{{ $imgUrl($image) }}"
                                data-role="{{ $i === 0 ? 'main' : '' }}"
                                aria-label="{{ __('shop.view_details') }} {{ $i + 1 }}"
                                @class(['shrink-0 overflow-hidden rounded-xl', 'ring-2 ring-sage' => $i === 0, 'opacity-60' => $i !== 0])>
                            <img src="{{ $imgUrl($image) }}" alt="" width="90" height="120" loading="lazy"
                                 class="h-[110px] w-[82px] object-cover">
                        </button>
                    @endforeach
                </div>
            </section>

            {{-- المعلومات --}}
            <section>
                <p class="micro-label mb-3 text-sage">
                    <a href="{{ route('department.show', [app()->getLocale(), $product->department->slug]) }}" class="hover:underline">{{ $product->department->name }}</a> ·
                    <a href="{{ route('category.show', [app()->getLocale(), $product->department->slug, $product->category->slug]) }}" class="hover:underline">{{ $product->category->name }}</a>
                </p>

                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h1 class="max-w-md text-3xl font-extrabold leading-snug sm:text-4xl">{{ $productName }}</h1>
                    <button type="button" class="fav-btn !static !shadow-none !bg-surface" data-fav="{{ $product->id }}" aria-label="{{ __('shop.wishlist') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    </button>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span class="code-chip">{{ $product->code }}</span>
                    @if (! $product->stock_tracking || $product->totalStock() > 0)
                        <span class="status-pill status-delivered"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ __('shop.in_stock') }}</span>
                    @else
                        <span class="status-pill status-cancelled"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ __('shop.out_of_stock') }}</span>
                    @endif
                </div>

                {{-- السعر --}}
                <div class="mt-5 flex flex-wrap items-baseline gap-3 border-y border-line py-5">
                    <span class="text-3xl font-extrabold {{ $onSale ? 'text-sale' : '' }}">{{ \App\Support\Money::format($product->effectivePrice()) }}</span>
                    @if ($onSale)
                        <s class="price-old !text-base">{{ \App\Support\Money::format($product->price) }}</s>
                        <span class="product-badge !static bg-sale text-white">{{ __('shop.discount', ['percent' => $product->discountPercent()]) }}</span>
                    @endif
                </div>

                @if ($shortDesc = $product->getTranslation('short_description', app()->getLocale(), false))
                    <p class="mt-5 leading-loose text-ink/70">{{ $shortDesc }}</p>
                @endif

                {{-- الألوان --}}
                @if (count($colorSwatches) > 0)
                    <div class="mt-7">
                        <div class="mb-3 flex items-center justify-between">
                            <h2 class="font-bold">{{ __('shop.color') }}: <span id="color-name" class="font-extrabold text-sage">{{ $colorSwatches[0]['name'] }}</span></h2>
                        </div>
                        <input type="hidden" id="selected-color" value="{{ $colorSwatches[0]['name'] }}">
                        <div class="flex flex-wrap gap-3">
                            @foreach ($colorSwatches as $i => $swatch)
                                <label class="swatch cursor-pointer" data-img="{{ $swatch['img'] ?: $mainImage }}" title="{{ $swatch['name'] }}">
                                    <input type="radio" name="color" value="{{ $swatch['name'] }}" @checked($i === 0)>
                                    <span style="background: {{ $swatch['hex'] }}"></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- المقاسات --}}
                @if ($hasSizes)
                    <div class="mt-7">
                        <div class="mb-3 flex items-center justify-between">
                            <h2 class="font-bold">{{ __('shop.size') }}</h2>
                            <button type="button" data-open="#size-guide-modal"
                                    class="inline-flex items-center gap-1.5 text-sm font-bold text-sage underline-offset-4 hover:underline">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h3v5a1 1 0 0 0 1 1h3V6h3v14h3V9h3a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1z" transform="rotate(90 12 12)"/></svg>
                                {{ __('shop.size_guide') }}
                            </button>
                        </div>
                        <input type="hidden" id="selected-size" value="" data-variant-id="">
                        <div class="flex flex-wrap gap-2">
                            @foreach ($sizeMatrix as $size)
                                <label title="{{ __('shop.size') }} {{ $size['label'] }}" data-out="{{ $size['out'] ? 'true' : 'false' }}">
                                    <input type="radio" name="size" value="{{ $size['label'] }}" data-variant-id="{{ $size['variant_id'] }}" @disabled($size['out'])>
                                    <span class="size-box {{ $size['out'] ? 'is-out' : '' }}">{{ $size['display_label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p id="size-hint" class="error-text hidden"></p>
                    </div>
                @endif

                {{-- الكمية والإضافة --}}
                @if (! $product->isInStock() === false)
                    <div class="mt-8 flex flex-wrap items-stretch gap-3">
                        <x-shop.quantity-input/>
                        <button type="button" id="add-to-cart-btn" class="btn btn-primary min-w-[180px] flex-1" data-add-to-cart
                                data-id="{{ $product->id }}"
                                data-name="{{ $productName }}" data-code="{{ $product->code }}"
                                data-price="{{ (float) $product->effectivePrice() }}"
                                data-img="{{ $mainImage }}"
                                data-qty-source="#qty-input"
                                @if ($hasSizes) data-require-size="true" @endif
                                data-open-cart="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            {{ __('shop.add_to_cart') }}
                        </button>
                    </div>
                @endif

                {{-- الطلب عبر واتساب (Buy-now يمر عبر الخادم أولاً — spec §8) --}}
                <form action="{{ route('checkout.buy-now', app()->getLocale()) }}" method="POST" class="mt-3" id="buy-now-form">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="variant_id" id="buy-now-variant" value="">
                    <input type="hidden" name="quantity" id="buy-now-quantity" value="1">

                    {{-- نموذج التواصل المختصر داخل نفس الصفحة (يظهر عند الضغط) --}}
                    <details class="rounded-panel bg-white p-0">
                        <summary id="wa-buy-summary" class="btn btn-whatsapp w-full cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                            {{ __('shop.buy_now') }}
                        </summary>
                        <div class="mt-3 grid gap-3 p-4 sm:p-5">
                            @if ($errors->any())
                                <p class="error-text">{{ $errors->first() }}</p>
                            @endif
                            <div>
                                <label class="field-label" for="bn-name">{{ __('shop.full_name') }}</label>
                                <input id="bn-name" name="customer_name" required class="input" value="{{ old('customer_name') }}">
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="field-label" for="bn-phone">{{ __('shop.phone_number') }}</label>
                                    <input id="bn-phone" name="customer_phone" type="tel" required dir="ltr" class="input" value="{{ old('customer_phone') }}">
                                </div>
                                <div>
                                    <label class="field-label" for="bn-city">{{ __('shop.city') }}</label>
                                    <input id="bn-city" name="customer_city" class="input" value="{{ old('customer_city') }}">
                                </div>
                            </div>
                            <div>
                                <label class="field-label" for="bn-notes">{{ __('shop.notes') }}</label>
                                <textarea id="bn-notes" name="notes" class="input !min-h-20">{{ old('notes') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">{{ __('shop.place_order') }}</button>
                        </div>
                    </details>
                    <script>
                        // مزامنة المتغيّر والكمية قبل إرسال buy-now
                        document.getElementById('buy-now-form').addEventListener('submit', function () {
                            const v = document.getElementById('selected-size')?.dataset.variantId;
                            const q = document.getElementById('qty-input')?.value || 1;
                            if (v) document.getElementById('buy-now-variant').value = v;
                            document.getElementById('buy-now-quantity').value = q;
                        });
                    </script>
                </form>

                <a href="{{ $askUrl }}" target="_blank" rel="noopener"
                   class="mt-2 inline-block text-sm font-semibold text-sage underline-offset-4 hover:underline">
                    {{ __('shop.ask_about_product') }}
                </a>

                {{-- التفاصيل --}}
                @if ($desc = $product->getTranslation('description', app()->getLocale(), false))
                    <details class="accordion-item mt-7 border-b border-line" open>
                        <summary>{{ __('shop.description') }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="accordion-body prose-shop">{{ $desc }}</div>
                    </details>
                @endif

                @if ($material = $product->getTranslation('material', app()->getLocale(), false))
                    <details class="accordion-item border-b border-line">
                        <summary>{{ __('shop.material') }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="accordion-body">{{ $material }}</div>
                    </details>
                @endif

                @if ($care = $product->getTranslation('care_instructions', app()->getLocale(), false))
                    <details class="accordion-item border-b border-line">
                        <summary>{{ __('shop.care_instructions') }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="accordion-body">{{ $care }}</div>
                    </details>
                @endif
            </section>
        </div>

        {{-- نافذة دليل المقاسات --}}
        <div id="size-guide-modal" class="overlay hidden fixed inset-0 z-[80] grid place-items-center p-4">
            <div class="scrim absolute inset-0 bg-ink/50 opacity-0 backdrop-blur-sm transition-opacity duration-300 [.is-open_&]:opacity-100"></div>
            <div class="panel relative w-full max-w-lg translate-y-4 opacity-0 shadow-lift transition-all duration-300 [.is-open_&]:translate-y-0 [.is-open_&]:opacity-100">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-xl font-extrabold">{{ __('shop.size_guide') }}</h2>
                    <button type="button" class="icon-btn" data-close aria-label="{{ __('shop.close_menu') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <table class="table-order overflow-hidden rounded-xl border border-line text-center">
                    <thead class="bg-surface">
                    <tr><th class="px-3 py-2.5">{{ __('shop.size') }}</th><th class="px-3 py-2.5">S</th><th class="px-3 py-2.5">M</th><th class="px-3 py-2.5">L</th><th class="px-3 py-2.5">XL</th></tr>
                    </thead>
                    <tbody>
                    <tr class="border-t border-line"><td class="px-3 py-2.5 font-bold">CM</td><td>84–88</td><td>88–92</td><td>92–97</td><td>97–103</td></tr>
                    </tbody>
                </table>
                <p class="mt-4 rounded-xl bg-surface p-4 text-sm leading-relaxed text-ink/65">
                    {{ __('whatsapp.size_guide_note') }}
                </p>
            </div>
        </div>

        {{-- منتجات ذات صلة --}}
        @if ($related->isNotEmpty())
            <section class="mt-20 border-t border-line pt-14">
                <x-shop.section-heading
                    :eyebrow="__('shop.related_products')"
                    :title="$product->category->name"
                    :action-url="route('category.show', [app()->getLocale(), $product->department->slug, $product->category->slug])"
                    :action-label="__('shop.view_all')"/>

                <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($related as $rel)
                        <x-shop.product-card :product="$rel"/>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endsection
