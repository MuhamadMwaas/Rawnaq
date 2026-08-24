@extends('layouts.shop')

@section('title', __('shop.account_orders') . ' | ' . __('shop.brand'))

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
            <aside class="h-fit rounded-panel bg-white p-5 shadow-soft max-lg:order-2">
                <div class="mb-4 flex items-center gap-3 border-b border-line pb-4">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-sage text-lg font-extrabold text-cream">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate font-extrabold">{{ auth()->user()->name }}</p>
                    </div>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('account.dashboard', app()->getLocale()) }}" class="footer-link !text-ink/70">{{ __('shop.account_title') }}</a>
                    <a href="{{ route('account.orders', app()->getLocale()) }}" class="footer-link !text-sage !font-bold">— {{ __('shop.account_orders') }}</a>
                </nav>
            </aside>

            <div class="max-lg:order-1">
                <h1 class="display-2 !text-3xl">{{ __('shop.account_orders') }} ({{ $orders->total() }})</h1>

                <div class="mt-6 space-y-4">
                    @forelse ($orders as $order)
                        <details class="accordion-item panel !rounded-panel bg-white shadow-soft" open>
                            <summary>
                                <span class="flex flex-wrap items-center gap-3">
                                    <span class="code-chip">{{ $order->order_number }}</span>
                                    <span class="status-pill {{ $statusClass[$order->status->value] }}">{{ $order->status->getLabel() }}</span>
                                    <span class="text-xs text-muted">{{ $order->created_at->format('Y/m/d') }}</span>
                                </span>
                                <span class="flex items-center gap-3">
                                    <strong class="text-sage">{{ \App\Support\Money::format($order->grand_total) }}</strong>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
                                </span>
                            </summary>
                            <ul class="accordion-body space-y-2 border-t border-line pt-4">
                                @foreach ($order->items as $item)
                                    <li class="flex items-center justify-between gap-3">
                                        <span class="min-w-0 truncate">{{ $item->product_name }}
                                            <span class="code-chip ms-1">{{ $item->product_code }}</span>
                                            @if ($item->size_label || $item->colorName())
                                                <span class="text-muted">({{ collect([$item->size_label, $item->colorName()])->filter()->implode(' · ') }} ×{{ $item->quantity }})</span>
                                            @endif
                                        </span>
                                        <strong class="shrink-0 text-sage">{{ \App\Support\Money::format($item->line_total) }}</strong>
                                    </li>
                                @endforeach
                            </ul>
                            {{-- إعادة فتح محادثة الواتساب لنفس الطلب --}}
                            <a href="{{ route('order.whatsapp', [app()->getLocale(), $order->order_number]) }}"
                               target="_blank" rel="noopener"
                               class="btn btn-outline mt-3 w-full !min-h-10 !py-1.5 text-sm">{{ __('shop.order_via_whatsapp') }}</a>
                        </details>
                    @empty
                        <x-shop.empty-state :title="__('shop.no_orders_yet')">
                            <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="btn btn-primary">{{ __('shop.browse_new') }}</a>
                        </x-shop.empty-state>
                    @endforelse
                </div>

                <div class="mt-8">
                    <x-shop.pagination :paginator="$orders"/>
                </div>
            </div>
        </div>
    </main>
@endsection
