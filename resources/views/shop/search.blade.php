@extends('layouts.shop')

@section('title', __('shop.search_title') . ' | ' . __('shop.brand'))
@section('meta_description', __('shop.search_title'))

@section('content')
    <main class="container-site">
        {{-- بحث كبير كما في search.html --}}
        <header class="pt-10 text-center" data-reveal>
            <h1 class="display-1 !text-4xl sm:!text-5xl">{{ __('shop.search_title') }}</h1>
            <form action="{{ route('search', app()->getLocale()) }}" method="GET" class="mx-auto mt-6 max-w-xl">
                <label class="sr-only" for="q-page">{{ __('shop.search') }}</label>
                <input id="q-page" name="q" type="search" value="{{ $term }}"
                       placeholder="{{ __('shop.search_placeholder') }}" autocomplete="off"
                       class="w-full rounded-full border border-line bg-white px-6 py-4 text-base shadow-soft transition-colors placeholder:text-muted focus:border-sage focus:outline-none">
            </form>
        </header>

        @if ($term === '')
            <x-shop.empty-state :title="__('shop.search_empty_q')" class="!py-8"/>
        @else
            <p class="mt-10 text-sm text-ink/60">
                {!! __('shop.search_results_for', ['q' => "<strong class='font-extrabold text-ink'>" . e($term) . "</strong>"]) !!}
                ({{ count($products) }})
            </p>

            <div class="grid grid-cols-2 gap-4 py-6 sm:gap-5 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-shop.product-card :product="$product"/>
                @endforeach
            </div>

            @if ($products->isEmpty())
                <x-shop.empty-state :title="__('shop.search_no_results')" :hint="__('shop.search_no_results_cta')">
                    <a href="{{ route('home', app()->getLocale()) }}" class="btn btn-outline">{{ __('shop.back_to_home') }}</a>
                </x-shop.empty-state>
            @endif
        @endif

        <div class="pb-12"></div>
    </main>
@endsection
