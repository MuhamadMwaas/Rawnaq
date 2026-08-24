@extends('layouts.shop')

@section('title', $category->getTranslation('name', app()->getLocale()) . ' | ' . __('shop.brand'))
@section('meta_description', $category->getTranslation('meta_description', app()->getLocale(), false)
    ?: $category->getTranslation('description', app()->getLocale(), false)
    ?: \App\Models\Setting::get('seo_description_' . app()->getLocale()))

@php
    $current = request()->query();
@endphp

@section('content')
    <main class="container-site">

        {{-- مسار التنقل --}}
        <nav class="breadcrumb pt-6" aria-label="{{ __('shop.main_navigation') }}">
            <a href="{{ route('home', app()->getLocale()) }}">{{ __('shop.brand') }}</a>
            <span class="sep">/</span>
            <a href="{{ route('department.show', [app()->getLocale(), $department->slug]) }}">{{ $department->name }}</a>
            <span class="sep">/</span>
            <span aria-current="page">{{ $category->name }}</span>
        </nav>

        <header class="mt-5 max-w-2xl">
            <h1 class="display-2">{{ $category->name }}</h1>
            @if ($description = $category->getTranslation('description', app()->getLocale(), false))
                <p class="mt-3 leading-loose text-ink/65">{{ $description }}</p>
            @endif
        </header>

        {{-- شريط الأدوات --}}
        <div class="sticky top-[72px] z-30 -mx-4 mt-8 border-y border-line bg-cream/95 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6">
            <div class="flex items-center justify-between gap-3">
                <button type="button" class="chip lg:hidden" data-open="#filters-drawer">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    {{ __('shop.filters') }}
                </button>
                <p class="text-sm text-ink/60 max-lg:hidden">{{ __('shop.results_count', ['count' => '<strong class=\'font-extrabold text-ink\'>' . $products->total() . '</strong>']) }}</p>

                <label class="ms-auto flex items-center gap-2 text-sm">
                    <span class="whitespace-nowrap text-ink/60 max-sm:hidden">{{ __('shop.sort_by') }}:</span>
                    <select oninput="const u=new URL(location);u.searchParams.set('sort',this.value);u.searchParams.delete('page');location=u"
                            class="input !min-h-10 w-auto !py-1.5 text-sm" aria-label="{{ __('shop.sort_by') }}">
                        <option value="latest" @selected(($current['sort'] ?? '') === 'latest')>{{ __('shop.sort_latest') }}</option>
                        <option value="best_selling" @selected(($current['sort'] ?? '') === 'best_selling')>{{ __('shop.sort_best_selling') }}</option>
                        <option value="price_asc" @selected(($current['sort'] ?? '') === 'price_asc')>{{ __('shop.sort_price_asc') }}</option>
                        <option value="price_desc" @selected(($current['sort'] ?? '') === 'price_desc')>{{ __('shop.sort_price_desc') }}</option>
                    </select>
                </label>
            </div>
        </div>

        {{-- التخطيط: فلاتر + شبكة --}}
        <div class="grid gap-10 py-10 lg:grid-cols-[250px_1fr]">
            {{-- الفلاتر (سطح المكتب) --}}
            <aside class="max-lg:hidden">
                <x-shop.filter-sidebar :filters="$filters" :current="$current"/>
            </aside>

            {{-- شبكة المنتجات --}}
            <div>
                <p class="mb-5 text-sm text-ink/60 lg:hidden">{!! __('shop.results_count', ['count' => "<strong class='font-extrabold text-ink'>{$products->total()}</strong>"]) !!}</p>

                <div class="grid grid-cols-2 gap-4 sm:gap-5 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <x-shop.product-card :product="$product"/>
                    @endforeach
                </div>

                @if ($products->isEmpty())
                    <x-shop.empty-state :title="__('shop.no_products')" :hint="__('shop.no_products_hint')">
                        <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="btn btn-outline">{{ __('shop.browse_new') }}</a>
                    </x-shop.empty-state>
                @else
                    <x-shop.pagination :paginator="$products"/>
                @endif
            </div>
        </div>

        {{-- درج الفلاتر للموبايل --}}
        <div id="filters-drawer" class="overlay hidden fixed inset-0 z-[70]">
            <div class="scrim absolute inset-0 bg-ink/40 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 [.is-open_&]:opacity-100"></div>
            <aside class="absolute inset-y-0 end-0 flex w-[88%] max-w-sm translate-x-full flex-col bg-white shadow-drawer transition-transform duration-300 rtl:translate-x-full ltr:-translate-x-full rtl:[.is-open_&]:translate-x-0 ltr:[.is-open_&]:translate-x-0">
                <div class="flex items-center justify-between border-b border-line p-5">
                    <h2 class="text-lg font-extrabold">{{ __('shop.filters') }}</h2>
                    <button type="button" class="icon-btn" data-close aria-label="{{ __('shop.close_menu') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto p-5">
                    <x-shop.filter-sidebar :filters="$filters" :current="$current"/>
                </div>
            </aside>
        </div>
    </main>
@endsection
