@extends('layouts.shop')

@section('title', __('shop.your_wishlist') . ' | ' . __('shop.brand'))

@section('content')
    <main class="container-site pb-20">
        <nav class="breadcrumb pt-6" aria-label="{{ __('shop.main_navigation') }}">
            <a href="{{ route('home', app()->getLocale()) }}">{{ __('shop.brand') }}</a>
            <span class="sep">/</span>
            <span aria-current="page">{{ __('shop.wishlist') }}</span>
        </nav>

        <h1 class="display-2 mt-5 !text-3xl sm:!text-4xl">{{ __('shop.your_wishlist') }}</h1>

        @if (auth()->check() && $products->isNotEmpty())
            {{-- المستخدم المسجّل: من قاعدة البيانات --}}
            <div class="grid grid-cols-2 gap-4 py-8 sm:gap-5 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-shop.product-card :product="$product"/>
                @endforeach
            </div>
        @else
            {{-- الزائر: JS يعرض المحفوظات من localStorage حسب ids --}}
            <div id="wishlist-guest" data-server-ids="{{ $serverIds }}">
                <div id="wishlist-guest-items" class="grid grid-cols-2 gap-4 py-8 sm:gap-5 lg:grid-cols-4"></div>

                <div id="wishlist-guest-empty" class="mt-4 flex flex-col items-center gap-4 rounded-panel bg-white py-16 text-center shadow-soft">
                    <span class="grid h-20 w-20 place-items-center rounded-full bg-sage-mist text-sale">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    </span>
                    <div>
                        <p class="text-lg font-extrabold">{{ __('shop.wishlist_empty') }}</p>
                        <p class="mt-1 max-w-sm text-sm leading-relaxed text-ink/60">{{ __('shop.wishlist_empty_cta') }}</p>
                    </div>
                    <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="btn btn-primary">{{ __('shop.browse_new') }}</a>
                </div>
            </div>
        @endif
    </main>

    @push('scripts')
        <script>
            // الزوار: نجلب بيانات المنتجات المحفوظة محلياً من endpoint خفيف
            (() => {
                const wrap = document.getElementById('wishlist-guest');
                if (!wrap) return;
                const ids = JSON.parse(wrap.dataset.serverIds || '[]').map(String)
                    .concat(JSON.parse(localStorage.getItem('rawnaq_wishlist') || '[]').map(String));
                const unique = [...new Set(ids)].filter(Boolean);
                if (!unique.length) return;
                fetch('/{{ app()->getLocale() }}/cart/api', { headers: { Accept: 'application/json' } }).catch(() => {});
                // نستخدم endpoint المنتجات بالمعرفات
                fetch(`/{{ app()->getLocale() }}/products/by-ids?ids=${unique.join(',')}`, { headers: { Accept: 'application/json' } })
                    .then(r => r.json())
                    .then(cards => {
                        if (!cards.length) return;
                        document.getElementById('wishlist-guest-empty')?.classList.add('hidden');
                        document.getElementById('wishlist-guest-items').innerHTML = cards.join('');
                        window.rawnaq?.wishlist.render();
                    })
                    .catch(() => {});
            })();
        </script>
    @endpush
@endsection
