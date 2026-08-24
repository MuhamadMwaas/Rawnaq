@extends('layouts.shop', ['home' => true])

@section('title', \App\Models\Setting::get('seo_title_' . app()->getLocale()))
@section('meta_description', \App\Models\Setting::get('seo_description_' . app()->getLocale()))

@section('content')
    {{-- ===================== HERO — حائط أخضر + رف الملابس ===================== --}}
    <section class="relative -mt-[calc(var(--header-height))] flex min-h-[88svh] items-center overflow-hidden">
        <img src="/storage/img/hero-wall.jpg" alt="" width="1920" height="1022" fetchpriority="high"
             class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-forest/70 via-transparent to-forest/30" aria-hidden="true"></div>

        <div class="container-site relative grid items-center gap-12 py-32 lg:grid-cols-2 lg:gap-8">
            {{-- النص (يمين في RTL) --}}
            <div class="order-2 lg:order-1" data-reveal>
                <h1 class="text-4xl font-extrabold leading-[1.2] text-cream sm:text-5xl lg:text-[3.3rem]">
                    {{ __('shop.hero_title_1') }}<br>{{ __('shop.hero_title_2') }}
                </h1>

                <p class="mt-6 max-w-md leading-loose text-cream/75">
                    {{ __('shop.hero_sub') }}
                </p>

                <a href="{{ route('new-arrivals', app()->getLocale()) }}"
                   class="mt-8 inline-flex items-center gap-2.5 rounded-full bg-cream px-8 py-3.5 text-sm font-extrabold text-forest shadow-lift transition hover:bg-white">
                    {{ __('shop.shop_now') }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
                </a>

                {{-- ميزات صغيرة تحت الزر --}}
                <div class="mt-12 flex flex-wrap gap-x-9 gap-y-4">
                    @foreach ([
                        ['icon' => ['M12 14a6 6 0 1 0 0-12 6 6 0 0 0 0 12z', 'M15.5 13.5 17 22l-5-3-5 3 1.5-8.5'], 'label' => __('shop.feature_quality')],
                        ['icon' => ['M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z'], 'label' => __('shop.feature_design')],
                        ['icon' => ['M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8', 'M3 3v5h5'], 'label' => __('shop.feature_returns')],
                    ] as $feature)
                        <span class="flex items-center gap-2 text-xs font-bold text-cream/85">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="text-cream/70">
                                @foreach ($feature['icon'] as $d)<path d="{{ $d }}"/>@endforeach
                            </svg>
                            {{ $feature['label'] }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- صورة الرف (يسار في RTL) — تندمج بالحائط عبر قناع تلاشي --}}
            <div class="order-1 lg:order-2" data-reveal>
                <img src="/storage/img/hero-rack.png" alt="" width="1217" height="1293" fetchpriority="high"
                     class="mx-auto w-full max-w-[540px] select-none opacity-95 [-webkit-mask-image:linear-gradient(to_left,transparent_0%,black_42%)] [mask-image:linear-gradient(to_left,transparent_0%,black_42%)]">
            </div>
        </div>
    </section>

    {{-- ===================== تسوق حسب الفئة — بطاقات أيقونات ===================== --}}
    <section id="categories" class="bg-shell">
        <div class="container-site py-16 sm:py-20">
            <x-shop.section-title :title="__('shop.shop_by_category')"/>

            <div class="mt-10 grid grid-cols-3 gap-3 sm:grid-cols-6 sm:gap-4">
                @forelse ($categories as $category)
                    <a href="{{ route('category.show', [app()->getLocale(), $category->department->slug, $category->slug]) }}"
                       class="group flex flex-col items-center gap-3 rounded-2xl bg-white px-3 py-6 shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift"
                       data-reveal>
                        <x-shop.category-icon :code="$category->code"
                                              class="h-9 w-9 text-forest transition duration-300 group-hover:scale-110"/>
                        <span class="text-[13px] font-bold text-ink">{{ $category->name }}</span>
                    </a>
                @empty
                    <p class="col-span-full py-8 text-center text-sm text-muted">{{ __('shop.no_products') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== مجموعات مميزة — 3 بطاقات كبيرة ===================== --}}
    <section class="bg-shell">
        <div class="container-site relative py-4 pb-20">
            <a href="{{ route('new-arrivals', app()->getLocale()) }}"
               class="absolute end-0 top-0 hidden items-center gap-1 text-sm font-bold text-forest transition hover:text-sage sm:inline-flex"
               data-reveal>
                {{ __('shop.view_all') }}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="rtl:rotate-180"><path d="m9 18 6-6-6-6"/></svg>
            </a>

            <x-shop.section-title :title="__('shop.featured_collections')"/>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @forelse ($collections as $collection)
                    @php
                        $url = match ($collection->slug) {
                            'gifts' => route('gifts', app()->getLocale()),
                            'offers' => route('offers', app()->getLocale()),
                            default => route('new-arrivals', app()->getLocale()),
                        };
                        $image = \App\Support\Media::url(
                            $collection->image,
                            '/storage/img/' . ($collectionImages[$collection->slug] ?? 'product-01.svg'),
                        );
                    @endphp
                    <a href="{{ $url }}" class="group overflow-hidden rounded-panel bg-forest text-cream shadow-soft transition duration-300 hover:shadow-lift"
                       data-reveal>
                        <div class="aspect-[4/3] overflow-hidden">
                            <img src="{{ $image }}" alt="{{ $collection->name }}" width="800" height="600" loading="lazy"
                                 class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        </div>
                        <div class="p-6 text-center">
                            <h3 class="text-lg font-extrabold">{{ $collection->name }}</h3>
                            <p class="mt-1.5 truncate text-xs text-cream/65">{{ $collection->description }}</p>
                            <span class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-cream px-5 py-2 text-[11px] font-extrabold text-forest transition group-hover:bg-white">
                                {{ __('shop.shop_now') }}
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full py-8 text-center text-sm text-muted">{{ __('shop.no_products') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===================== الأكثر مبيعاً — شريط أخضر داكن ===================== --}}
    <section class="bg-forest py-16 sm:py-20">
        <div class="container-site relative">
            <a href="{{ route('new-arrivals', app()->getLocale()) }}"
               class="absolute end-0 top-0 hidden items-center gap-1 text-sm font-bold text-cream/70 transition hover:text-cream sm:inline-flex"
               data-reveal>
                {{ __('shop.view_all') }}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="rtl:rotate-180"><path d="m9 18 6-6-6-6"/></svg>
            </a>

            <x-shop.section-title :title="__('shop.best_sellers')" tone="dark"/>

            <div class="mt-10 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
                @forelse ($bestSellers as $product)
                    @php
                        $primary = $product->primaryImage();
                        $img = $primary?->urlFile() ?? '/storage/img/product-01.svg';
                        $name = $product->getTranslation('name', app()->getLocale(), false)
                            ?: $product->getTranslation('name', 'ar', false);
                        $sale = $product->isOnSale();
                    @endphp
                    <a href="{{ route('product.show', [app()->getLocale(), $product->slug]) }}"
                       class="group relative block rounded-2xl bg-white p-3 shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift"
                       data-reveal>
                        <div class="relative aspect-[3/4] overflow-hidden rounded-xl bg-sage-mist">
                            <img src="{{ $img }}" alt="{{ $name }}" width="600" height="800" loading="lazy"
                                 class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            @if (! $product->isInStock())
                                <span class="absolute start-2.5 top-2.5 rounded-full bg-ink/60 px-2.5 py-1 text-[10px] font-bold text-cream backdrop-blur">{{ __('shop.out_of_stock') }}</span>
                            @elseif ($sale)
                                <span class="absolute start-2.5 top-2.5 rounded-full bg-sale px-2.5 py-1 text-[10px] font-bold text-white">{{ __('shop.discount', ['percent' => $product->discountPercent()]) }}</span>
                            @elseif ($product->isNewArrival())
                                <span class="absolute start-2.5 top-2.5 rounded-full bg-sage px-2.5 py-1 text-[10px] font-bold text-cream">{{ __('shop.new') }}</span>
                            @endif
                        </div>
                        <h3 class="mt-3 truncate px-1 text-[13px] font-bold text-ink">{{ $name }}</h3>
                        <div class="mt-1 flex items-baseline gap-2 px-1 pb-1">
                            <span class="text-sm font-extrabold {{ $sale ? 'text-sale' : 'text-ink' }}">{{ \App\Support\Money::format($product->effectivePrice()) }}</span>
                            @if ($sale)
                                <s class="text-[11px] text-muted">{{ \App\Support\Money::format($product->price) }}</s>
                            @endif
                        </div>
                    </a>
                @empty
                    <p class="col-span-full py-8 text-center text-sm text-cream/60">{{ __('shop.no_products') }}</p>
                @endforelse
            </div>

            {{-- نقاط الكاروسيل (زخرفية كما في التصميم) --}}
            <div class="mt-9 flex justify-center gap-2" aria-hidden="true">
                <span class="h-1.5 w-5 rounded-full bg-cream"></span>
                <span class="h-1.5 w-5 rounded-full bg-cream/25"></span>
                <span class="h-1.5 w-5 rounded-full bg-cream/25"></span>
                <span class="h-1.5 w-5 rounded-full bg-cream/25"></span>
            </div>
        </div>
    </section>

    {{-- ===================== أفضل العروض — بطاقات ترويجية ===================== --}}
    @if ($offers->isNotEmpty())
        <section class="bg-shell">
            <div class="container-site relative py-16 sm:py-20">
                <a href="{{ route('offers', app()->getLocale()) }}"
                   class="absolute end-0 top-16 hidden items-center gap-1 text-sm font-bold text-forest transition hover:text-sage sm:inline-flex"
                   data-reveal>
                    {{ __('shop.view_all') }}
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="rtl:rotate-180"><path d="m9 18 6-6-6-6"/></svg>
                </a>

                <x-shop.section-title :title="__('shop.best_offers')"/>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($offers as $product)
                        @php
                            $primary = $product->primaryImage();
                            $img = $primary?->urlFile() ?? '/storage/img/product-01.svg';
                        @endphp
                        <div class="flex justify-between gap-3 rounded-2xl bg-white p-5 shadow-soft" data-reveal>
                            <div class="flex flex-col items-start">
                                <span class="text-[11px] font-bold text-muted">{{ __('shop.discount_up_to') }}</span>
                                <span class="mt-1 text-3xl font-extrabold leading-none text-forest">{{ $product->discountPercent() }}%</span>
                                <span class="mt-2 text-[11px] text-muted">{{ __('shop.on_group', ['name' => $product->category?->name]) }}</span>
                                <a href="{{ route('product.show', [app()->getLocale(), $product->slug]) }}"
                                   class="mt-4 inline-flex items-center rounded-full bg-forest px-4 py-2 text-[11px] font-bold text-cream transition hover:bg-sage-strong">
                                    {{ __('shop.shop_now') }}
                                </a>
                            </div>
                            <img src="{{ $img }}" alt="" width="96" height="112" loading="lazy"
                                 class="h-28 w-24 shrink-0 self-end rounded-xl object-cover">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== لماذا تختارنا؟ ===================== --}}
    <section class="bg-shell">
        <div class="container-site pb-20 pt-4">
            <x-shop.section-title :title="__('shop.why_us')"/>

            <div class="mt-12 grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4">
                @foreach ([
                    ['icon' => ['M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2', 'M15 18H9', 'M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14', 'M17 18m-2 0a2 2 0 1 0 4 0 2 2 0 1 0-4 0', 'M7 18m-2 0a2 2 0 1 0 4 0 2 2 0 1 0-4 0'], 't' => __('shop.why_ship_t'), 'd' => __('shop.why_ship_d')],
                    ['icon' => ['M12 14a6 6 0 1 0 0-12 6 6 0 0 0 0 12z', 'M15.5 13.5 17 22l-5-3-5 3 1.5-8.5'], 't' => __('shop.why_quality_t'), 'd' => __('shop.why_quality_d')],
                    ['icon' => ['M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'], 't' => __('shop.why_safe_t'), 'd' => __('shop.why_safe_d')],
                    ['icon' => ['M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8', 'M3 3v5h5'], 't' => __('shop.why_return_t'), 'd' => __('shop.why_return_d')],
                ] as $item)
                    <div class="text-center" data-reveal>
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-forest">
                            @foreach ($item['icon'] as $d)<path d="{{ $d }}"/>@endforeach
                        </svg>
                        <h3 class="mt-3 text-sm font-extrabold text-ink">{{ $item['t'] }}</h3>
                        <p class="mx-auto mt-1.5 max-w-[190px] text-xs leading-relaxed text-muted">{{ $item['d'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
