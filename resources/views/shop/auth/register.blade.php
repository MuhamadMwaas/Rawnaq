@extends('layouts.shop')

@section('title', __('shop.create_account') . ' | ' . __('shop.brand'))

@section('content')
    <main class="container-site pb-20">
        <div class="mx-auto mt-10 grid max-w-4xl overflow-hidden rounded-panel shadow-lift md:grid-cols-2">
            {{-- النموذج أولاً في التسجيل (تبديل عن login) --}}
            <div class="order-2 bg-white p-8 sm:p-12 md:order-1">
                <h1 class="text-2xl font-extrabold">{{ __('shop.create_account') }}</h1>
                <p class="mt-1 text-sm text-ink/60">{{ __('shop.register_subtitle') }}</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-sale-soft p-3 text-sm font-semibold text-sale">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('register.store', app()->getLocale()) }}" method="POST" class="mt-6 grid gap-4">
                    @csrf
                    <div>
                        <label class="field-label" for="rg-name">{{ __('shop.name') }}</label>
                        <input id="rg-name" name="name" type="text" required value="{{ old('name') }}"
                               @class(['input', 'input-error' => $errors->has('name')]) autocomplete="name">
                    </div>
                    <div>
                        <label class="field-label" for="rg-email">{{ __('shop.email') }}</label>
                        <input id="rg-email" name="email" type="email" required value="{{ old('email') }}"
                               @class(['input', 'input-error' => $errors->has('email')]) autocomplete="email">
                    </div>
                    <div>
                        <label class="field-label" for="rg-password">{{ __('shop.password') }}</label>
                        <input id="rg-password" name="password" type="password" required minlength="8"
                               @class(['input', 'input-error' => $errors->has('password')]) autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-full">{{ __('shop.create_account') }}</button>
                </form>

                <p class="mt-6 text-sm text-ink/60">
                    {{ __('shop.have_account') }}
                    <a href="{{ route('login', app()->getLocale()) }}" class="font-bold text-sage hover:underline">{{ __('shop.login') }}</a>
                </p>
            </div>

            <div class="order-1 hidden flex-col justify-between bg-sage-dark p-10 text-cream md:flex md:order-2">
                <a href="{{ route('home', app()->getLocale()) }}" class="leading-none">
                    <span class="block text-3xl font-extrabold tracking-tight">{{ __('shop.brand') }}</span>
                    <span class="micro-label mt-1 block text-[10px] text-cream/60">RAWNAQ</span>
                </a>
                <div>
                    <h2 class="display-2 !text-3xl">{{ __('shop.register_title') }}</h2>
                    <p class="mt-3 leading-loose text-cream/70">{{ __('shop.footer_about') }}</p>
                </div>
                <p class="text-xs text-cream/50">© {{ now()->year }} {{ __('shop.brand') }}</p>
            </div>
        </div>
    </main>
@endsection
