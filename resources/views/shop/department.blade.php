@extends('layouts.shop')

@section('title', $department->getTranslation('name', app()->getLocale()) . ' | ' . __('shop.brand'))
@section('meta_description', __('shop.department_meta_description'))

@section('content')
    {{-- بانر القسم --}}
    <section class="relative overflow-hidden bg-sage-deep text-cream">
        @php($fallback = '/storage/img/cat-' . ($department->slug === 'men' ? 'men' : ($department->slug === 'accessories' ? 'accessories' : 'women')) . '.svg')
        <img src="{{ \App\Support\Media::url($department->image, $fallback) }}"
             alt="" width="600" height="600"
             class="absolute end-0 top-0 h-full w-1/2 object-cover opacity-25 max-md:hidden" loading="lazy">
        <div class="container-site relative py-14 sm:py-20">
            <nav class="breadcrumb !text-cream/60" aria-label="{{ __('shop.main_navigation') }}">
                <a href="{{ route('home', app()->getLocale()) }}">{{ __('shop.brand') }}</a>
                <span class="sep">/</span>
                <span aria-current="page">{{ $department->name }}</span>
            </nav>
            <p class="micro-label mt-5 mb-3 text-cream/70">{{ __('shop.footer_shop') }}</p>
            <h1 class="display-1">{{ $department->name }}</h1>
            <p class="mt-4 max-w-lg leading-loose text-cream/80">{{ __('shop.discover_collection') }}</p>
        </div>
    </section>

    {{-- التصنيفات الفرعية --}}
    <section class="section-y">
        <div class="container-site">
            <h2 class="display-2 mb-8 !text-3xl sm:!text-4xl" data-reveal>{{ __('shop.filter_category') }}</h2>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @forelse ($categories as $category)
                    <a href="{{ route('category.show', [app()->getLocale(), $department->slug, $category->slug]) }}"
                       class="group" data-reveal>
                        <div class="product-media !aspect-square bg-sage-mist">
                            <img src="{{ \App\Support\Media::url($category->image) }}"
                                 alt="{{ $category->name }}" width="600" height="800" loading="lazy"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <p class="mt-3 text-center text-sm font-bold transition-colors group-hover:text-sage">{{ $category->name }}</p>
                    </a>
                @empty
                    <x-shop.empty-state :title="__('shop.no_products')" :hint="__('shop.no_products_hint')"/>
                @endforelse
            </div>
        </div>
    </section>

    {{-- الأكثر رواجاً في القسم --}}
    @if ($trending->isNotEmpty())
        <section class="border-t border-line bg-white">
            <div class="section-y">
                <div class="container-site">
                    <div class="mb-8 flex items-end justify-between gap-6">
                        <div data-reveal>
                            <p class="micro-label mb-2 text-sage">{{ __('shop.editors_picks') }}</p>
                            <h2 class="display-2 !text-3xl sm:!text-4xl">{{ __('shop.rawnaq_picks') }}</h2>
                        </div>
                        <a href="{{ route('category.show', [app()->getLocale(), $department->slug, optional($categories->first())->slug]) }}"
                           class="btn btn-outline shrink-0">{{ __('shop.view_all') }}</a>
                    </div>

                    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                        @foreach ($trending as $product)
                            <x-shop.product-card :product="$product"/>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
