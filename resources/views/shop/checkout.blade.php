@extends('layouts.shop')

@section('title', __('shop.checkout_title') . ' | ' . __('shop.brand'))

@section('content')
    <main class="container-site pb-20">
        <nav class="breadcrumb pt-6" aria-label="{{ __('shop.main_navigation') }}">
            <a href="{{ route('home', app()->getLocale()) }}">{{ __('shop.brand') }}</a>
            <span class="sep">/</span>
            <a href="{{ route('cart.index', app()->getLocale()) }}">{{ __('shop.cart') }}</a>
            <span class="sep">/</span>
            <span aria-current="page">{{ __('shop.proceed_checkout') }}</span>
        </nav>

        {{-- خطوات التدفق --}}
        <ol class="mx-auto mt-6 flex max-w-md items-center gap-2 text-xs font-bold text-muted" aria-label="{{ __('shop.place_order') }}">
            <li class="flex items-center gap-1.5 text-sage"><span class="grid h-6 w-6 place-items-center rounded-full bg-sage text-[10px] text-cream">✓</span> {{ __('shop.cart') }}</li>
            <li class="h-px flex-1 bg-sage"></li>
            <li class="flex items-center gap-1.5 text-ink"><span class="grid h-6 w-6 place-items-center rounded-full bg-sage text-[10px] text-cream">2</span> {{ __('shop.full_name') }}</li>
            <li class="h-px flex-1 bg-line"></li>
            <li class="flex items-center gap-1.5"><span class="grid h-6 w-6 place-items-center rounded-full border border-line text-[10px]">3</span> {{ __('whatsapp.greeting') }}</li>
        </ol>

        <h1 class="display-2 mt-8 !text-3xl sm:!text-4xl">{{ __('shop.checkout_title') }}</h1>
        <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/60">{{ __('shop.checkout_sub') }}</p>

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-sale-soft p-4 text-sm font-semibold text-sale">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- نموذج POST حقيقي مع CSRF (spec §15) --}}
        <form id="checkout-form" action="{{ route('checkout.store', app()->getLocale()) }}" method="POST"
              class="mt-8 grid items-start gap-8 lg:grid-cols-[1fr_380px]">
            @csrf

            <div id="checkout-form-wrap" class="rounded-panel bg-white p-6 shadow-soft sm:p-8">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="field-label" for="co-name">{{ __('shop.full_name') }} *</label>
                        <input id="co-name" name="customer_name" type="text" required minlength="3"
                               value="{{ old('customer_name') }}" placeholder="{{ __('shop.name') }}"
                               @class(['input', 'input-error' => $errors->has('customer_name')]) autocomplete="name">
                    </div>
                    <div>
                        <label class="field-label" for="co-phone">{{ __('shop.phone_number') }} *</label>
                        <input id="co-phone" name="customer_phone" type="tel" required pattern="[0-9+\s]{7,15}"
                               value="{{ old('customer_phone') }}" placeholder="09XXXXXXXX" dir="ltr"
                               @class(['input text-start', 'input-error' => $errors->has('customer_phone')]) autocomplete="tel">
                        <p class="error-text hidden">{{ __('common.required', ['attribute' => __('shop.phone_number')]) }}</p>
                    </div>
                    <div>
                        <label class="field-label" for="co-city">{{ __('shop.city') }}</label>
                        <input id="co-city" name="customer_city" type="text"
                               value="{{ old('customer_city') }}" @class(['input']) list="cities-list">
                        <datalist id="cities-list">
                            <option value="دمشق"><option value="حلب"><option value="حمص"><option value="حماة">
                            <option value="اللاذقية"><option value="طرطوس"><option value="إدلب"><option value="دير الزور">
                            <option value="الحسكة"><option value="الرقة"><option value="درعا"><option value="السويداء"><option value="قنيطرة">
                        </datalist>
                    </div>
                    <div>
                        <label class="field-label" for="co-address">{{ __('shop.address') }}</label>
                        <input id="co-address" name="customer_address" type="text"
                               value="{{ old('customer_address') }}" class="input" autocomplete="street-address">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="co-notes">{{ __('shop.notes') }}</label>
                        <textarea id="co-notes" name="notes" rows="4" class="input">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- مراجعة الطلب --}}
            <aside id="checkout-review-panel" class="h-fit rounded-panel bg-white p-6 shadow-soft lg:sticky lg:top-32">
                <h2 class="mb-4 text-lg font-extrabold">{{ __('shop.order_review') }}</h2>
                <div id="checkout-review" class="max-h-[280px] space-y-4 overflow-y-auto pe-1"></div>
                <div id="checkout-empty" class="hidden rounded-xl bg-surface p-4 text-sm text-ink/60">
                    <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="font-bold text-sage hover:underline">{{ __('shop.checkout_empty') }}</a>
                </div>

                <dl class="mt-5 space-y-3 border-t border-line pt-4 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-ink/60">{{ __('shop.items_count', ['count' => 0]) }}</dt>
                        <dd id="checkout-count" class="font-bold">0</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-ink/60">{{ __('shop.subtotal') }}</dt>
                        <dd id="checkout-subtotal" class="font-bold">0 {{ __('shop.currency') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-ink/60">{{ __('shop.shipping_note') }}</dt>
                    </div>
                </dl>
                <div class="mt-4 flex items-baseline justify-between border-t border-line pt-4">
                    <span class="font-extrabold">{{ __('shop.total') }}</span>
                    <strong id="checkout-total" class="text-xl font-extrabold text-sage">0 {{ __('shop.currency') }}</strong>
                </div>

                <button type="submit" class="btn btn-whatsapp mt-6 w-full">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    {{ __('shop.place_order') }}
                </button>
                <p class="mt-3 text-center text-[11px] leading-relaxed text-muted">
                    {{ __('whatsapp.thanks_note') }}
                </p>
            </aside>
        </form>
    </main>
@endsection
