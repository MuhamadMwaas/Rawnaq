@extends('layouts.shop')

@section('title', $page->getTranslation('title', app()->getLocale()) . ' | ' . __('shop.brand'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($page->getTranslation('body', app()->getLocale(), false) ?: ''), 150))

@section('content')
    <main class="container-site pb-20">
        <div class="grid gap-10 pt-6 lg:grid-cols-[240px_1fr]">
            {{-- قائمة الصفحات الجانبية --}}
            <aside class="h-fit rounded-panel bg-white p-5 shadow-soft max-lg:order-2">
                <h2 class="micro-label mb-3 text-ink/50">{{ __('shop.footer_pages') }}</h2>
                <ul class="space-y-1">
                    @foreach ($pages as $p)
                        <li>
                            <a href="{{ route('page.show', [app()->getLocale(), $p->slug]) }}"
                               @class(['footer-link !text-ink/70', '!text-sage font-bold' => $p->slug === $page->slug])>
                                {{ $p->title }}
                            </a>
                        </li>
                    @endforeach
                    <li><a href="{{ route('contact', app()->getLocale()) }}" class="footer-link !text-ink/70">{{ __('shop.contact_title') }}</a></li>
                </ul>
            </aside>

            {{-- جسم الصفحة --}}
            <article class="max-lg:order-1">
                <nav class="breadcrumb" aria-label="{{ __('shop.main_navigation') }}">
                    <a href="{{ route('home', app()->getLocale()) }}">{{ __('shop.brand') }}</a>
                    <span class="sep">/</span>
                    <span aria-current="page">{{ $page->title }}</span>
                </nav>

                <h1 class="display-2 mt-4 !text-3xl sm:!text-4xl">{{ $page->title }}</h1>

                <div class="prose-shop mt-8">
                    {!! nl2br(e($page->body)) !!}
                </div>
            </article>
        </div>
    </main>
@endsection
