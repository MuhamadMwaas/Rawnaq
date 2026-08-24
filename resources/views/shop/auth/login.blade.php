@extends('layouts.shop')

@section('title', __('shop.login') . ' | ' . __('shop.brand'))

@section('content')
    <main class="container-site pb-20">
        <div class="mx-auto mt-10 grid max-w-4xl overflow-hidden rounded-panel shadow-lift md:grid-cols-2">
            {{-- لوحة sage-dark الجانبية --}}
            <div class="hidden flex-col justify-between bg-sage-dark p-10 text-cream md:flex">
                <a href="{{ route('home', app()->getLocale()) }}" class="leading-none">
                    <span class="block text-3xl font-extrabold tracking-tight">{{ __('shop.brand') }}</span>
                    <span class="micro-label mt-1 block text-[10px] text-cream/60">RAWNAQ</span>
                </a>
                <div>
                    <h2 class="display-2 !text-3xl">{{ __('shop.welcome_back') }}</h2>
                    <p class="mt-3 leading-loose text-cream/70">{{ __('shop.login_subtitle') }}</p>
                </div>
                <p class="text-xs text-cream/50">© {{ now()->year }} {{ __('shop.brand') }}</p>
            </div>

            {{-- النموذج --}}
            <div class="bg-white p-8 sm:p-12">
                <h1 class="text-2xl font-extrabold">{{ __('shop.login') }}</h1>
                <p class="mt-1 text-sm text-ink/60">{{ __('shop.login_subtitle') }}</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-sale-soft p-3 text-sm font-semibold text-sale">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.attempt', app()->getLocale()) }}" method="POST" class="mt-6 grid gap-4">
                    @csrf
                    <div>
                        <label class="field-label" for="lg-email">{{ __('shop.email') }}</label>
                        <input id="lg-email" name="email" type="email" required value="{{ old('email') }}"
                               @class(['input', 'input-error' => $errors->has('email')]) autocomplete="email">
                    </div>
                    <div>
                        <label class="field-label" for="lg-password">{{ __('shop.password') }}</label>
                        <input id="lg-password" name="password" type="password" required
                               @class(['input', 'input-error' => $errors->has('password')]) autocomplete="current-password">
                    </div>
                    <label class="check-row">
                        <input type="checkbox" name="remember" value="1">
                        <span>{{ __('shop.remember_me') }}</span>
                    </label>
                    <button type="submit" class="btn btn-primary w-full">{{ __('shop.login') }}</button>
                </form>

                <p class="mt-6 text-sm text-ink/60">
                    {{ __('shop.no_account') }}
                    <a href="{{ route('register', app()->getLocale()) }}" class="font-bold text-sage hover:underline">{{ __('shop.create_account') }}</a>
                </p>
            </div>
        </div>
    </main>
@endsection
