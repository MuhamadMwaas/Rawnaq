@php
    $waNumber = \App\Models\Setting::get('whatsapp_number', '');
    $storeName = __('shop.brand');
    $phone = \App\Models\Setting::get('contact_phone', '');
    $email = \App\Models\Setting::get('contact_email', '');
    $address = \App\Models\Setting::get('address_' . app()->getLocale(), '');
@endphp

<footer class="bg-forest text-cream">
    <div class="container-site">

        {{-- بطاقة النشرة البريدية --}}
        <div class="pt-14">
            <div class="relative overflow-hidden rounded-panel bg-forest-2 p-8 sm:p-10" data-reveal>
                <div class="relative z-10 grid items-center gap-6 md:grid-cols-2">
                    <div class="text-center md:text-start">
                        <h2 class="text-xl font-extrabold sm:text-2xl">{{ __('shop.home_news_t') }}</h2>
                        <p class="mt-2 text-sm text-cream/65">{{ __('shop.home_news_d') }}</p>
                    </div>
                    <form id="newsletter-form" action="{{ route('newsletter.subscribe', [app()->getLocale()]) }}" method="POST"
                          class="flex flex-col gap-3 sm:flex-row">
                        @csrf
                        <label class="sr-only" for="nl-email">{{ __('shop.newsletter_email') }}</label>
                        <input id="nl-email" name="email" type="email" required placeholder="{{ __('shop.newsletter_email') }}"
                               class="min-h-12 flex-1 rounded-full border-transparent bg-white px-5 text-sm text-ink placeholder:text-muted focus:outline-none">
                        <button type="submit" class="btn min-h-12 border border-cream/20 bg-sage-dark !px-7 !text-cream hover:!bg-black">
                            {{ __('shop.newsletter_subscribe') }}
                        </button>
                    </form>
                </div>
                <div class="pointer-events-none absolute -end-10 -top-10 h-48 w-48 rounded-full bg-cream/5" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-12 -start-8 h-40 w-40 rounded-full bg-cream/5" aria-hidden="true"></div>
            </div>
        </div>

        {{-- الأعمدة --}}
        <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1.1fr]">
            {{-- العلامة --}}
            <div>
                <a href="{{ route('home', app()->getLocale()) }}" class="inline-block leading-none">
                    <span class="block text-3xl font-extrabold tracking-tight text-cream">{{ $storeName }}</span>
                    <span class="micro-label mt-1 block text-[10px] text-cream/50">RAWNAQ</span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-loose text-cream/60">{{ __('shop.footer_about') }}</p>

                <div class="mt-5 flex items-center gap-3">
                    <a href="{{ \App\Models\Setting::get('instagram_url', '#') }}" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="{{ \App\Models\Setting::get('facebook_url', '#') }}" target="_blank" rel="noopener" class="social-btn" aria-label="Facebook">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="{{ \App\Models\Setting::get('tiktok_url', '#') }}" target="_blank" rel="noopener" class="social-btn" aria-label="TikTok">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.3 0 .6.05.88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.04-.1z"/></svg>
                    </a>
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="social-btn" aria-label="WhatsApp">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    </a>
                </div>
            </div>

            {{-- روابط سريعة --}}
            <nav aria-label="{{ __('shop.quick_links') }}">
                <h3 class="micro-label mb-4 text-cream/50">{{ __('shop.quick_links') }}</h3>
                <ul class="space-y-1">
                    <li><a href="{{ route('home', app()->getLocale()) }}" class="footer-link">{{ __('shop.nav_new') }}</a></li>
                    @foreach (collect($shopDepartments)->take(1) as $department)
                        <li><a href="{{ route('department.show', [app()->getLocale(), $department['slug']]) }}" class="footer-link">{{ __('shop.footer_shop') }} — {{ $department['name'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('offers', app()->getLocale()) }}" class="footer-link">{{ __('shop.nav_offers') }}</a></li>
                    <li><a href="{{ route('gifts', app()->getLocale()) }}" class="footer-link">{{ __('shop.nav_gifts') }}</a></li>
                    <li><a href="{{ route('contact', app()->getLocale()) }}" class="footer-link">{{ __('shop.contact_title') }}</a></li>
                </ul>
            </nav>

            {{-- خدمة العملاء --}}
            <nav aria-label="{{ __('shop.customer_service') }}">
                <h3 class="micro-label mb-4 text-cream/50">{{ __('shop.customer_service') }}</h3>
                <ul class="space-y-1">
                    <li><a href="{{ route('contact', app()->getLocale()) }}" class="footer-link">{{ __('shop.contact_title') }}</a></li>
                    <li><a href="{{ route('page.show', [app()->getLocale(), 'size-guide']) }}" class="footer-link">{{ __('pages.size_guide') }}</a></li>
                    <li><a href="{{ route('page.show', [app()->getLocale(), 'shipping-and-return']) }}" class="footer-link">{{ __('pages.shipping_and_return') }}</a></li>
                    <li><a href="{{ route('page.show', [app()->getLocale(), 'privacy-policy']) }}" class="footer-link">{{ __('pages.privacy_policy') }}</a></li>
                    <li><a href="{{ route('page.show', [app()->getLocale(), 'terms']) }}" class="footer-link">{{ __('pages.terms') }}</a></li>
                </ul>
            </nav>

            {{-- معلومات التواصل --}}
            <div>
                <h3 class="micro-label mb-4 text-cream/50">{{ __('shop.contact_info') }}</h3>
                <ul class="space-y-3 text-sm text-cream/75">
                    @if ($phone)
                        <li class="flex items-center gap-2.5">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-cream/50"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span dir="ltr">{{ $phone }}</span>
                        </li>
                    @endif
                    @if ($email)
                        <li class="flex items-center gap-2.5">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-cream/50"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <span dir="ltr">{{ $email }}</span>
                        </li>
                    @endif
                    @if ($address)
                        <li class="flex items-center gap-2.5">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-cream/50"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $address }}
                        </li>
                    @endif
                    <li class="flex items-center gap-2.5">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-cream/50"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        {{ \App\Models\Setting::get('working_hours_' . app()->getLocale(), '') }}
                    </li>
                </ul>
            </div>
        </div>

        {{-- الشريط السفلي --}}
        <div class="border-t border-cream/10 py-5 text-center">
            <p class="text-xs text-cream/55">{{ __('shop.rights_reserved_line', ['year' => now()->year]) }}</p>
        </div>
    </div>
</footer>
