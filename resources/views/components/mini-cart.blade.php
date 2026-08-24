{{-- درج السلة المصغّر — يُملأ من JS عبر /cart/api (القالب minicart.html) --}}
<div id="mini-cart" class="overlay hidden fixed inset-0 z-[70]">
    <div class="scrim absolute inset-0 bg-ink/40 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 [.is-open_&]:opacity-100"></div>
    <aside class="absolute inset-y-0 end-0 flex w-[92%] max-w-md flex-col bg-white shadow-drawer transition-transform duration-300 rtl:translate-x-full ltr:-translate-x-full rtl:[.is-open_&]:translate-x-0 ltr:[.is-open_&]:translate-x-0">
        <div class="flex items-center justify-between border-b border-line p-5">
            <h2 class="text-lg font-extrabold">{{ __('shop.mini_cart_title') }}</h2>
            <button type="button" class="icon-btn" data-close aria-label="{{ __('shop.close_menu') }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div id="mini-cart-items" class="flex-1 overflow-y-auto px-5"></div>

        <div id="mini-cart-empty" class="flex flex-1 flex-col items-center justify-center gap-4 px-8 text-center">
            <span class="grid h-20 w-20 place-items-center rounded-full bg-sage-mist text-sage">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            <div>
                <p class="font-extrabold">{{ __('shop.cart_empty') }}</p>
                <p class="mt-1 text-sm text-ink/60">{{ __('shop.mini_cart_empty') }}</p>
            </div>
            <a href="{{ route('new-arrivals', app()->getLocale()) }}" class="btn btn-outline" data-close>{{ __('shop.browse_new') }}</a>
        </div>

        <div id="mini-cart-footer" class="hidden border-t border-line bg-surface p-5">
            <div class="flex items-center justify-between text-sm">
                <span class="text-ink/60">{{ __('shop.subtotal') }}</span>
                <strong id="mini-cart-subtotal" class="text-base font-extrabold">0 {{ __('shop.currency') }}</strong>
            </div>
            <p class="mt-1 text-xs text-muted">{{ __('shop.shipping_note') }}</p>
            <div class="mt-4 grid gap-2">
                <a href="{{ route('checkout.show', app()->getLocale()) }}" class="btn btn-primary w-full">{{ __('shop.proceed_checkout') }}</a>
                <a href="{{ route('cart.index', app()->getLocale()) }}" class="btn btn-ghost w-full">{{ __('shop.mini_cart_view') }}</a>
            </div>
        </div>
    </aside>
</div>
