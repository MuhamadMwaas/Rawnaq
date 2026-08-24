@extends('layouts.shop')

@section('title', __('shop.account_title') . ' | ' . __('shop.brand'))

@php
    $statusClass = [
        'pending' => 'status-pending', 'confirmed' => 'status-confirmed',
        'shipped' => 'status-shipped', 'delivered' => 'status-delivered',
        'cancelled' => 'status-cancelled',
    ];
@endphp

@section('content')
    <main class="container-site pb-20">
        <div class="grid gap-10 pt-8 lg:grid-cols-[240px_1fr]">
            {{-- Sidebar --}}
            <aside class="h-fit rounded-panel bg-white p-5 shadow-soft">
                <div class="mb-5 flex items-center gap-3 border-b border-line pb-4">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-sage text-lg font-extrabold text-cream">
                        {{ mb_substr($user->name, 0, 1) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate font-extrabold">{{ $user->name }}</p>
                        <p class="text-xs text-muted" dir="ltr">{{ $user->email }}</p>
                    </div>
                </div>

                <nav class="space-y-1">
                    <a href="{{ route('account.dashboard', app()->getLocale()) }}" class="footer-link !text-sage !font-bold">— {{ __('shop.account_title') }}</a>
                    <a href="{{ route('account.orders', app()->getLocale()) }}" class="footer-link !text-ink/70">{{ __('shop.account_orders') }}</a>
                    <a href="{{ route('wishlist', app()->getLocale()) }}" class="footer-link !text-ink/70">{{ __('shop.wishlist') }}</a>
                </nav>

                <form action="{{ route('logout', app()->getLocale()) }}" method="POST" class="mt-4 border-t border-line pt-4">
                    @csrf
                    <button type="submit" class="text-sm font-bold text-sale hover:underline">{{ __('shop.logout') }}</button>
                </form>
            </aside>

            {{-- المحتوى --}}
            <div class="grid content-start gap-6">
                <header>
                    <h1 class="display-2 !text-3xl">{{ __('shop.account_title') }}</h1>
                    <p class="mt-2 text-sm text-muted">{{ __('shop.account_member_since', ['date' => $user->created_at->format('Y/m/d')]) }}</p>
                </header>

                {{-- إحصاءات --}}
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-panel bg-white p-5 shadow-soft">
                        <p class="micro-label text-muted">{{ __('shop.account_orders') }}</p>
                        <p class="mt-2 text-2xl font-extrabold text-sage">{{ __('shop.account_orders_count', ['count' => $ordersCount]) }}</p>
                    </div>
                    <a href="{{ route('wishlist', app()->getLocale()) }}" class="rounded-panel bg-white p-5 shadow-soft transition-shadow hover:shadow-lift">
                        <p class="micro-label text-muted">{{ __('shop.wishlist') }}</p>
                        <p class="mt-2 text-2xl font-extrabold text-sage">♥</p>
                    </a>
                    <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="rounded-panel bg-sage p-5 shadow-soft transition-shadow hover:shadow-lift">
                        <p class="micro-label !text-cream/70">{{ __('shop.browse_new') }}</p>
                        <p class="mt-2 text-sm font-bold leading-relaxed text-cream">{{ __('shop.new_arrivals_title') }} ←</p>
                    </a>
                </div>

                {{-- آخر طلب --}}
                @if ($latestOrder)
                    <div class="panel">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-lg font-extrabold">{{ __('shop.latest_order') }}</h2>
                            <span class="status-pill {{ $statusClass[$latestOrder->status->value] }}">{{ $latestOrder->status->getLabel() }}</span>
                        </div>

                        <p class="code-chip">{{ $latestOrder->order_number }}</p>
                        <p class="mt-2 text-xs text-muted">{{ $latestOrder->created_at->format('Y/m/d H:i') }}</p>

                        <ul class="mt-4 space-y-2 border-t border-line pt-4 text-sm">
                            @foreach ($latestOrder->items as $item)
                                <li class="flex items-center justify-between gap-3">
                                    <span class="min-w-0 truncate">{{ $item->product_name }}
                                        @if ($item->size_label || $item->colorName())
                                            <span class="text-muted">({{ collect([$item->size_label, $item->colorName()])->filter()->implode(' · ') }} ×{{ $item->quantity }})</span>
                                        @endif
                                    </span>
                                    <strong class="shrink-0 text-sage">{{ \App\Support\Money::format($item->line_total) }}</strong>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-4 flex items-baseline justify-between border-t border-line pt-3">
                            <span class="font-extrabold">{{ __('shop.order_total') }}</span>
                            <strong class="text-lg font-extrabold text-sage">{{ \App\Support\Money::format($latestOrder->grand_total) }}</strong>
                        </div>
                    </div>
                @else
                    <x-shop.empty-state :title="__('shop.no_orders_yet')">
                        <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="btn btn-primary">{{ __('shop.browse_new') }}</a>
                    </x-shop.empty-state>
                @endif
            </div>
        </div>
    </main>
@endsection
