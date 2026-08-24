@props(['home' => false])

@php
    $waNumber = \App\Models\Setting::get('whatsapp_number', '');
    $currentRoute = request()->route()?->getName();

    /*
     | وضع الهيرو ($home): هيدر شفاف فوق خلفية داكنة.
     | الألوان تُمرَّر هنا كـ utilities صريحة على كل عنصر — لا نعتمد على
     | تجاوز الكاسكاد لأن طبقة utilities تتفوق دائماً على components.
     */
    $dark = $home;
    $switcherPill = $dark
        ? 'border-white/30 text-cream/90 hover:bg-white/10'
        : 'border-ink/20 text-ink/70 hover:border-sage hover:text-sage';
    $iconBtnTone = $dark
        ? '!border-white/30 !bg-white/10 !text-cream hover:!border-white/60 hover:!text-white'
        : '';
@endphp

<header class="site-header {{ $home ? 'site-header--home' : '' }}">
    <div class="container-site">
        {{-- الصف الأول --}}
        <div class="flex items-center gap-3 py-4 sm:gap-5">
            <button type="button" class="icon-btn lg:hidden {{ $iconBtnTone }}" data-open="#mobile-nav" aria-label="{{ __('shop.open_menu') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
            </button>

            <a href="{{ route('home', app()->getLocale()) }}" class="logo-mark shrink-0 text-center leading-none">
                <span class="block font-sans text-2xl font-extrabold tracking-tight {{ $dark ? 'text-cream' : 'text-ink' }}">{{ __('shop.brand') }}</span>
                <span class="micro-label mt-1 block text-[9px] {{ $dark ? 'text-cream/60' : 'text-muted' }}">RAWNAQ</span>
            </a>

            <form action="{{ route('search', app()->getLocale()) }}" class="hidden min-w-0 flex-1 md:block">
                <label class="sr-only" for="q-desktop">{{ __('shop.search') }}</label>
                <input id="q-desktop" name="q" type="search" value="{{ request('q') }}"
                       placeholder="{{ __('shop.search_placeholder') }}" autocomplete="off"
                       class="w-full rounded-full border px-5 py-2.5 text-sm transition-colors focus:border-sage focus:outline-none {{ $dark ? 'border-transparent bg-white text-ink placeholder:text-ink/45' : 'border-line/70 bg-white/60 text-ink backdrop-blur placeholder:text-muted' }}">
            </form>

            <div class="ms-auto flex items-center gap-2 sm:gap-3">
                {{-- مبدّل اللغة — جوال فقط (سطح المكتب يستخدم مبدّل شريط التنقل) --}}
                <a href="{{ \App\Support\Url::toLocale(app()->getLocale() === 'ar' ? 'en' : 'ar') }}"
                   class="micro-label inline-flex items-center rounded-full border px-3 py-2 transition-colors lg:hidden {{ $switcherPill }}"
                   aria-label="{{ __('shop.language_switch') }}">
                    {{ __('shop.language_switch') }}
                </a>

                @auth
                    <a href="{{ route('account.dashboard', app()->getLocale()) }}" class="icon-btn max-lg:hidden {{ $iconBtnTone }}" aria-label="{{ __('shop.my_account') }}">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                @else
                    <a href="{{ route('login', app()->getLocale()) }}" class="icon-btn max-lg:hidden {{ $iconBtnTone }}" aria-label="{{ __('shop.my_account') }}">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                @endauth

                <a href="{{ route('wishlist', app()->getLocale()) }}" class="icon-btn {{ $iconBtnTone }}" aria-label="{{ __('shop.wishlist') }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    <span class="badge-count js-wish-count" data-empty>0</span>
                </a>

                <button type="button" class="icon-btn {{ $iconBtnTone }}" data-open="#mini-cart" aria-label="{{ __('shop.cart') }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="badge-count js-cart-count" data-empty>0</span>
                </button>
            </div>
        </div>

        {{-- الصف الثاني: التنقل --}}
        <nav class="hidden items-center justify-between gap-6 pb-3 lg:flex" aria-label="{{ __('shop.main_navigation') }}">
            <ul class="flex items-center gap-7">
                @foreach ($shopDepartments as $department)
                    @php($isActive = str_starts_with($currentRoute, 'department') && request()->route('departmentSlug') === $department['slug'])
                    <li>
                        <a class="nav-link {{ $isActive ? ($dark ? 'font-extrabold text-white' : 'font-extrabold text-sage') : ($dark ? 'text-cream/85 hover:text-white' : 'text-ink/80 hover:text-sage') }}"
                           href="{{ route('department.show', [app()->getLocale(), $department['slug']]) }}">{{ $department['name'] }}</a>
                    </li>
                @endforeach

                @php($offersActive = $currentRoute === 'offers')
                <li>
                    <a class="nav-link font-extrabold {{ $offersActive
                        ? ($dark ? 'text-white' : 'text-sale')
                        : ($dark ? 'text-cream hover:text-white' : 'text-sale') }}"
                       href="{{ route('offers', app()->getLocale()) }}">{{ __('shop.nav_offers') }}</a>
                </li>
                <li>
                    <a class="nav-link {{ $currentRoute === 'gifts' ? ($dark ? 'font-extrabold text-white' : 'font-extrabold text-sage') : ($dark ? 'text-cream/85 hover:text-white' : 'text-ink/80 hover:text-sage') }}"
                       href="{{ route('gifts', app()->getLocale()) }}">{{ __('shop.nav_gifts') }}</a>
                </li>
                <li>
                    <a class="nav-link {{ $currentRoute === 'new-arrivals' ? ($dark ? 'font-extrabold text-white' : 'font-extrabold text-sage') : ($dark ? 'text-cream/85 hover:text-white' : 'text-ink/80 hover:text-sage') }}"
                       href="{{ route('new-arrivals', app()->getLocale()) }}">{{ __('shop.nav_new') }}</a>
                </li>
            </ul>

            <div class="flex items-center gap-3">
                <a href="{{ \App\Support\Url::toLocale(app()->getLocale() === 'ar' ? 'en' : 'ar') }}"
                   class="micro-label inline-flex items-center rounded-full border px-3 py-1.5 transition-colors {{ $switcherPill }}"
                   aria-label="{{ __('shop.language_switch') }}">{{ __('shop.language_switch') }}</a>

                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
                   class="inline-flex min-h-9 items-center gap-2 rounded-full bg-sage px-4 text-xs font-bold text-cream transition-colors hover:bg-sage-strong">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    {{ __('shop.order_via_whatsapp') }}
                </a>
            </div>
        </nav>
    </div>
</header>
