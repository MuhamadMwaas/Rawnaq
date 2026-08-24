@extends('layouts.shop')

@section('title', __('shop.offers_page_title') . ' | ' . __('shop.brand'))
@section('meta_description', __('shop.offers_page_sub'))

@php
    $current = request()->query();
@endphp

@section('content')
    <main class="container-site">
        <header class="sale-soft mt-6 rounded-panel bg-sale-soft px-6 py-10 text-center sm:py-14" data-reveal>
            <p class="micro-label mb-3 text-sale">{{ __('shop.offers_only') }}</p>
            <h1 class="display-1 !text-4xl sm:!text-5xl">{{ __('shop.offers_page_title') }}</h1>
            <p class="mx-auto mt-3 max-w-md leading-loose text-ink/60">{{ __('shop.offers_page_sub') }}</p>

            {{-- فلاتر سريعة chips --}}
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                @foreach ([['label' => __('shop.sort_latest'), 'sort' => 'latest'], ['label' => __('shop.sort_price_asc'), 'sort' => 'price_asc'], ['label' => __('shop.sort_price_desc'), 'sort' => 'price_desc']] as $chip)
                    <a href="{{ URL::current() }}?{{ http_build_query(array_merge(request()->query(), ['sort' => $chip['sort']])) }}"
                       @class(['chip', '!border-sage !bg-sage !text-cream' => ($current['sort'] ?? 'latest') === $chip['sort']])>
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
    </main>
@endsection
