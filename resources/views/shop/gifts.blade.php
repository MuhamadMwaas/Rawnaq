@extends('layouts.shop')

@section('title', __('shop.gifts_page_title') . ' | ' . __('shop.brand'))
@section('meta_description', __('shop.gifts_page_sub'))

@php
    $waNumber = \App\Models\Setting::get('whatsapp_number', '');
    $current = request()->query();
@endphp

@section('content')
    <main class="container-site">
        <header class="pt-10 text-center" data-reveal>
            <p class="micro-label mb-3 text-sage">{{ __('shop.nav_gifts') }}</p>
            <h1 class="display-1 !text-4xl sm:!text-5xl">{{ __('shop.gifts_page_title') }}</h1>
            <p class="mx-auto mt-3 max-w-md leading-loose text-ink/60">{{ __('shop.gifts_page_sub') }}</p>

            {{-- فلاتر الهدايا: لها / له --}}
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                @foreach ([['label' => __('shop.view_all'), 'for' => null], ['label' => __('shop.gift_for_her'), 'for' => 'her'], ['label' => __('shop.gift_for_him'), 'for' => 'him']] as $chip)
                    @php($u = $chip['for'] ? array_filter(array_merge(request()->query(), ['for' => $chip['for']])) : array_diff_key(request()->query(), ['for' => 1]))
                    <a href="{{ url()->current() . (count($u) ? '?' . http_build_query($u) : '') }}"
                       @class(['chip', '!border-sage !bg-sage !text-cream' => ($current['for'] ?? null) === ($chip['for'])])>
                        {{ $chip['label'] }}
                    </a>
                @endforeach
            </div>
        </header>

        <div class="grid grid-cols-2 gap-4 py-10 sm:gap-5 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-shop.product-card :product="$product"/>
            @endforeach
        </div>

        @if ($products->isEmpty())
            <x-shop.empty-state :title="__('shop.no_products')" :hint="__('shop.no_products_hint')">
                <a href="{{ route('home', app()->getLocale()) }}" class="btn btn-outline">{{ __('shop.back_to_home') }}</a>
            </x-shop.empty-state>
        @else
            <div class="pb-12">
                <x-shop.pagination :paginator="$products"/>
            </div>
        @endif

        {{-- بانر مساعدة الهدايا --}}
        <section class="mb-12 overflow-hidden rounded-panel bg-gradient-to-bl from-sage to-sage-deep p-8 text-center text-cream shadow-soft sm:p-14" data-reveal>
            <h2 class="display-2 !text-2xl sm:!text-3xl">{{ __('shop.need_help_gift') }}</h2>
            <p class="mx-auto mt-3 max-w-md leading-loose text-cream/80">{{ __('shop.need_help_gift_text') }}</p>
            <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode(__('whatsapp.float_greeting')) }}"
               target="_blank" rel="noopener"
               class="btn mt-6 !bg-whatsapp !text-white hover:!bg-whatsapp-strong">{{ __('shop.contact_us_on_whatsapp') }}</a>
        </section>
    </main>
@endsection
