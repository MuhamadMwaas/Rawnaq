@extends('layouts.shop')

@section('title', __('shop.your_cart') . ' | ' . __('shop.brand'))

@section('content')
    <main class="container-site pb-20">
        <nav class="breadcrumb pt-6" aria-label="{{ __('shop.main_navigation') }}">
            <a href="{{ route('home', app()->getLocale()) }}">{{ __('shop.brand') }}</a>
            <span class="sep">/</span>
            <span aria-current="page">{{ __('shop.cart') }}</span>
        </nav>

        <h1 class="display-2 mt-5 !text-3xl sm:!text-4xl">{{ __('shop.your_cart') }}</h1>

        {{-- حالة فارغة (JS يقلب hidden حسب حالة السلة من الخادم) --}}
        <div id="cart-page-empty" class="mt-10 flex flex-col items-center gap-4 rounded-panel bg-white py-16 text-center shadow-soft">
            <span class="grid h-24 w-24 place-items-center rounded-full bg-sage-mist text-sage">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            <div>
                <p class="text-lg font-extrabold">{{ __('shop.cart_empty') }}</p>
                <p class="mt-1 max-w-sm text-sm leading-relaxed text-ink/60">{{ __('shop.cart_empty_cta') }}</p>
            </div>
            <div class="flex flex-wrap justify-center gap-2">
                <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="btn btn-primary">{{ __('shop.browse_new') }}</a>
                <a href="{{ route('offers', app()->getLocale()) }}" class="btn btn-ghost">{{ __('shop.nav_offers') }}</a>
            </div>
        </div>

        {{-- محتوى السلة --}}
        <div id="cart-page-content" class="mt-8 hidden grid gap-8 lg:grid-cols-[1fr_360px]">
            <div class="rounded-panel bg-white px-5 shadow-soft sm:px-7">
                <div class="hidden grid-cols-[1fr_auto_auto] gap-6 border-b border-line py-4 text-xs font-extrabold uppercase tracking-wide text-muted sm:grid">
                    <span>{{ __('shop.description') }}</span>
                    <span>{{ __('shop.quantity') }}</span>
                    <span class="text-end">{{ __('shop.total') }}</span>
                </div>
                <div id="cart-page-items"></div>
                <div class="flex items-center justify-between border-t border-line py-4">
                    <a href="{{ route('new-arrivals', app()->getLocale()) }}"
                       class="inline-flex items-center gap-2 text-sm font-bold text-sage hover:underline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="rtl:rotate-180"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
                        {{ __('shop.continue_shopping') }}
                    </a>
                </div>
            </div>

            <aside class="h-fit rounded-panel bg-white p-6 shadow-soft lg:sticky lg:top-32">
                <h2 class="mb-4 text-lg font-extrabold">{{ __('shop.order_review') }}</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-ink/60">{{ __('shop.subtotal') }}</dt>
                        <dd id="cart-subtotal" class="font-bold">0 {{ __('shop.currency') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-ink/60">{{ __('shop.shipping_note') }}</dt>
                    </div>
                </dl>
                <div class="my-4 h-px bg-line"></div>
                <div class="flex items-baseline justify-between">
                    <span class="font-extrabold">{{ __('shop.total') }}</span>
                    <strong id="cart-total" class="text-xl font-extrabold text-sage">0 {{ __('shop.currency') }}</strong>
                </div>

                <a href="{{ route('checkout.show', app()->getLocale()) }}" class="btn btn-primary mt-6 w-full">
                    {{ __('shop.proceed_checkout') }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="rtl:rotate-180"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                </a>

                <ul class="mt-5 space-y-2 text-xs leading-relaxed text-ink/55">
                    <li class="flex items-start gap-2">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-sage"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ __('shop.order_via_whatsapp') }}
                    </li>
                    <li class="flex items-start gap-2">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-sage"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ __('shop.shipping_note') }}
                    </li>
                </ul>
            </aside>
        </div>
    </main>
@endsection
