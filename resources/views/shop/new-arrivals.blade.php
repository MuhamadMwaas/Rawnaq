@extends('layouts.shop')

@section('title', __('shop.new_arrivals_title') . ' | ' . __('shop.brand'))
@section('meta_description', __('shop.new_arrivals_sub'))

@php
    $current = request()->query();
@endphp

@section('content')
    <main class="container-site">
        {{-- ترويسة بدون sidebar فلاتر (كما في new-arrivals.html) --}}
        <header class="pt-10 text-center" data-reveal>
            <p class="micro-label mb-3 text-sage">{{ __('shop.nav_new') }}</p>
            <h1 class="display-1 !text-4xl sm:!text-5xl">{{ __('shop.new_arrivals_title') }}</h1>
            <p class="mx-auto mt-3 max-w-md leading-loose text-ink/60">{{ __('shop.new_arrivals_sub') }}</p>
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
