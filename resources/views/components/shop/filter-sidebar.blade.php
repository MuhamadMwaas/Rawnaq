@props(['filters', 'current' => []])

{{-- نموذج الفلاتر: يُرسل GET ويحدّث بارامترات الرابط فعلياً (spec §7) --}}
<form method="GET" action="{{ $actionUrl ?? url()->current() }}" class="js-filter-form">
    @if (! empty($current['q']))
        <input type="hidden" name="q" value="{{ $current['q'] }}">
    @endif

    {{-- التصنيفات --}}
    <section class="border-b border-line pb-6">
        <h2 class="micro-label mb-4 text-ink/50">{{ __('shop.filter_category') }}</h2>
        <ul class="space-y-0.5">
            @foreach ($filters['categories'] as $category)
                <li>
                    <label class="check-row">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                               @checked(in_array($category->id, (array) ($current['categories'] ?? [])))>
                        <span>{{ $category->name }}</span>
                    </label>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- المقاسات (labels كما في spec ?sizes=M,L) --}}
    <section class="border-b border-line py-6">
        <h2 class="micro-label mb-4 text-ink/50">{{ __('shop.filter_size') }}</h2>
        <div class="flex flex-wrap gap-2">
            @foreach ($filters['sizes'] as $size)
                <label class="size-box !min-w-11 !rounded-lg">
                    <input type="checkbox" name="sizes[]" value="{{ $size->label }}"
                           @checked(in_array($size->label, (array) ($current['sizes'] ?? [])))>
                    {{ $size->label === 'OS' ? __('shop.one_size_label') : $size->label }}
                </label>
            @endforeach
        </div>
    </section>

    {{-- الألوان --}}
    <section class="border-b border-line py-6">
        <h2 class="micro-label mb-4 text-ink/50">{{ __('shop.filter_color') }}</h2>
        <div class="flex flex-wrap gap-3">
            @foreach ($filters['colors'] as $color)
                <label class="swatch" title="{{ $color->name }}">
                    <input type="checkbox" name="colors[]" value="{{ $color->id }}"
                           @checked(in_array($color->id, (array) ($current['colors'] ?? [])))>
                    <span style="background: {{ $color->hex }}"></span>
                </label>
            @endforeach
        </div>
    </section>

    {{-- نطاق السعر --}}
    <section class="border-b border-line py-6">
        <h2 class="micro-label mb-4 text-ink/50">{{ __('shop.filter_price') }}</h2>
        <div class="relative h-1 rounded-full bg-line">
            <div id="price-fill" class="absolute inset-y-0 rounded-full bg-sage"></div>
        </div>
        <div class="relative -mt-3 h-6">
            <input id="price-min" type="range" min="0" max="1000000" step="10000"
                   value="{{ (int) ($current['min_price'] ?? 120000) }}" aria-label="{{ __('shop.filter_price') }} min"
                   class="pointer-events-none absolute inset-x-0 w-full appearance-none bg-transparent [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:h-5 [&::-webkit-slider-thumb]:w-5 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-sage [&::-webkit-slider-thumb]:bg-white [&::-webkit-slider-thumb]:shadow-sm">
            <input id="price-max" type="range" min="0" max="1000000" step="10000"
                   value="{{ (int) ($current['max_price'] ?? 380000) }}" aria-label="{{ __('shop.filter_price') }} max"
                   class="pointer-events-none absolute inset-x-0 w-full appearance-none bg-transparent [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:h-5 [&::-webkit-slider-thumb]:w-5 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-sage [&::-webkit-slider-thumb]:bg-white [&::-webkit-slider-thumb]:shadow-sm">
            <input type="hidden" id="filter-price-min" name="min_price" value="{{ (int) ($current['min_price'] ?? 120000) }}">
            <input type="hidden" id="filter-price-max" name="max_price" value="{{ (int) ($current['max_price'] ?? 380000) }}">
        </div>
        <p class="mt-3 flex items-center justify-between text-sm font-bold">
            <span><span id="price-min-out">0</span> {{ __('shop.currency') }}</span>
            <span class="text-muted">–</span>
            <span><span id="price-max-out">0</span> {{ __('shop.currency') }}</span>
        </p>
    </section>

    {{-- الأنماط --}}
    <section class="border-b border-line py-6">
        <h2 class="micro-label mb-4 text-ink/50">{{ __('shop.filter_style') }}</h2>
        <div class="flex flex-wrap gap-2">
            @foreach ($filters['styles'] as $style)
                <label class="chip">
                    <input type="checkbox" class="sr-only" name="styles[]" value="{{ $style->id }}"
                           @checked(in_array($style->id, (array) ($current['styles'] ?? [])))>
                    {{ $style->name }}
                </label>
            @endforeach
        </div>
    </section>

    {{-- خيارات سريعة --}}
    <section class="space-y-2 py-6">
        <label class="check-row">
            <input type="checkbox" name="in_stock" value="1" @checked(! empty($current['in_stock']))>
            <span>{{ __('shop.filter_availability') }}</span>
        </label>
        <label class="check-row">
            <input type="checkbox" name="on_sale" value="1" @checked(! empty($current['on_sale']))>
            <span>{{ __('shop.offers_only') }}</span>
        </label>
    </section>

    <button type="reset" onclick="location = location.pathname + location.search.replace(/([?&](sizes|colors|styles|categories|brands|min_price|max_price|in_stock|on_sale|sort)=[^&]*)/g,'').replace(/^([^?]*)&/,'$1?')" class="btn btn-ghost w-full">
        {{ __('shop.clear_filters') }}
    </button>
</form>
