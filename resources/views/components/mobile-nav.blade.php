@php
    $waNumber = \App\Models\Setting::get('whatsapp_number', '');
@endphp

{{-- قائمة الموبايل — درج sage-dark (القالب §6.3) --}}
<div id="mobile-nav" class="overlay hidden fixed inset-0 z-[70]">
    <div class="scrim absolute inset-0 bg-ink/40 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 [.is-open_&]:opacity-100"></div>
    <aside class="absolute inset-y-0 start-0 flex w-[86%] max-w-sm translate-x-full flex-col bg-sage-dark text-cream shadow-drawer transition-transform duration-300 rtl:-translate-x-full ltr:translate-x-full rtl:[.is-open_&]:translate-x-0 ltr:[.is-open_&]:translate-x-0">
        <div class="flex items-center justify-between p-5">
            <span class="text-xl font-extrabold">{{ __('shop.brand') }}</span>
            <button type="button" class="icon-btn !border-cream/25 !bg-transparent !text-cream" data-close aria-label="{{ __('shop.close_menu') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('search', app()->getLocale()) }}" class="px-5 pb-4">
            <label class="sr-only" for="q-mobile">{{ __('shop.search') }}</label>
            <input id="q-mobile" name="q" type="search" placeholder="{{ __('shop.search_placeholder') }}" autocomplete="off"
                   class="w-full rounded-full border border-cream/20 bg-cream/10 px-5 py-3 text-sm text-cream placeholder:text-cream/50 focus:border-cream focus:outline-none">
        </form>
        <nav class="flex-1 overflow-y-auto px-5 pb-8" aria-label="{{ __('shop.main_navigation') }}">
            @foreach ($shopDepartments as $department)
                @if (! empty($department['categories']))
                    <details class="group border-b border-cream/10">
                        <summary class="flex cursor-pointer list-none items-center justify-between py-4 font-bold [&::-webkit-details-marker]:hidden">
                            {{ $department['name'] }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="transition-transform group-open:rotate-180"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <ul class="space-y-1 pb-4 ps-3 text-sm text-cream/75">
                            @foreach ($department['categories'] as $category)
                                <li><a class="block py-2 transition-colors hover:text-cream" href="{{ route('category.show', [app()->getLocale(), $department['slug'], $category['slug']]) }}">{{ $category['name'] }}</a></li>
                            @endforeach
                        </ul>
                    </details>
                @else
                    <a href="{{ route('department.show', [app()->getLocale(), $department['slug']]) }}" class="block border-b border-cream/10 py-4 font-bold transition-colors hover:text-cream/80">{{ $department['name'] }}</a>
                @endif
            @endforeach
            <a href="{{ route('offers', app()->getLocale()) }}" class="block border-b border-cream/10 py-4 font-bold !text-amber-300 transition-colors hover:text-amber-200">{{ __('shop.nav_offers') }}</a>
            <a href="{{ route('gifts', app()->getLocale()) }}" class="block border-b border-cream/10 py-4 font-bold transition-colors hover:text-cream/80">{{ __('shop.nav_gifts') }}</a>
            <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="block border-b border-cream/10 py-4 font-bold transition-colors hover:text-cream/80">{{ __('shop.nav_new') }}</a>

            <a href="{{ auth()->check() ? route('account.dashboard', app()->getLocale()) : route('login', app()->getLocale()) }}" class="block py-4 text-sm text-cream/70 transition-colors hover:text-cream">
                {{ auth()->check() ? __('shop.my_account') : __('shop.login') }}
            </a>
            <a href="{{ route('wishlist', app()->getLocale()) }}" class="block py-4 text-sm text-cream/70 transition-colors hover:text-cream">{{ __('shop.wishlist') }}</a>
            <a href="{{ \App\Support\Url::toLocale(app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="micro-label block py-4 text-sm text-cream/70 transition-colors hover:text-cream">
                {{ __('shop.language_switch') }}
            </a>
        </nav>
        <div class="border-t border-cream/10 p-5">
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-full">{{ __('shop.order_via_whatsapp') }}</a>
        </div>
    </aside>
</div>
