@extends('layouts.shop')

@section('title', __('shop.thanks_title') . ' | ' . __('shop.brand'))

@section('content')
    <main class="container-site pb-20">
        <div class="mx-auto mt-10 max-w-2xl">
            {{-- بطاقة التأكيد --}}
            <div class="rounded-panel bg-white p-8 text-center shadow-soft sm:p-12" data-reveal>
                <span class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-emerald-50 text-emerald-600">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                </span>

                <h1 class="display-2 mt-6 !text-3xl sm:!text-4xl">{{ __('shop.thanks_title') }}</h1>
                <p class="mt-3 leading-loose text-ink/65">{{ __('shop.thanks_sub') }}</p>

                <p class="mt-6 text-sm text-muted">{{ __('shop.order_number_label') }}</p>
                <p class="code-chip mx-auto mt-2 !text-base">{{ $order->order_number }}</p>

                {{-- فتح واتساب تلقائياً + زر يدوي + نسخ (spec §8) --}}
                <a href="{{ route('order.whatsapp', [app()->getLocale(), $order->order_number]) }}"
                   data-wa-auto
                   class="btn btn-whatsapp mt-8 w-full">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    {{ __('shop.open_whatsapp_now') }}
                </a>
                <button type="button" data-copy="{{ $order->whatsapp_message }}"
                        class="btn btn-outline mt-3 w-full">{{ __('shop.copy_order_message') }}</button>

                <p class="mt-3 text-[11px] leading-relaxed text-muted">
                    {{ __('shop.opening_whatsapp') }} {{ __('shop.whatsapp_blocked_hint') }}
                </p>

                <a href="{{ route('home', app()->getLocale()) }}" class="btn btn-ghost mt-6 w-full">{{ __('shop.back_to_home') }}</a>
            </div>

            {{-- ملخص القطع من اللقطة --}}
            <div class="panel mt-6">
                <h2 class="mb-4 text-lg font-extrabold">{{ __('shop.order_review') }}</h2>
                <ul class="space-y-3">
                    @foreach ($order->items as $item)
                        <li class="flex items-center justify-between gap-3 border-b border-line pb-3 last:border-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold">{{ $item->product_name }}</p>
                                <p class="code-chip mt-1">{{ $item->product_code }}</p>
                                <p class="mt-1 text-xs text-muted">
                                    {{ collect([$item->size_label, $item->colorName()])->filter()->implode(' · ') }} ×{{ $item->quantity }}
                                </p>
                            </div>
                            <strong class="shrink-0 text-sm font-extrabold text-sage">{{ \App\Support\Money::format($item->line_total) }}</strong>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex items-baseline justify-between border-t border-line pt-4">
                    <span class="font-extrabold">{{ __('shop.total') }}</span>
                    <strong class="text-xl font-extrabold text-sage">{{ \App\Support\Money::format($order->grand_total) }}</strong>
                </div>
            </div>
        </div>
    </main>
@endsection
