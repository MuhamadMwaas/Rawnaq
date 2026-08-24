<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', \App\Models\Setting::get('seo_title_' . app()->getLocale(), config('app.name')))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('seo_description_' . app()->getLocale(), ''))">

    @hasSection('canonical')
        <link rel="canonical" href="@yield('canonical')">
    @endif
    <link rel="alternate" hreflang="ar" href="{{ \App\Support\Url::toLocale('ar') }}">
    <link rel="alternate" hreflang="en" href="{{ \App\Support\Url::toLocale('en') }}">

    <link rel="icon" href="/storage/img/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>

<x-header :home="($home ?? false)"/>

<main id="top">
    @yield('content')
</main>

<x-footer/>
<x-mobile-nav/>
<x-mini-cart/>
<x-whatsapp-float/>

@stack('scripts')
</body>
</html>
