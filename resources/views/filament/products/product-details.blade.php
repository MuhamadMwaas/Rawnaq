@php
    /** @var \App\Models\Product $record */
    $record = $getRecord();

    $locale = app()->getLocale();
    $isPublished = $record->published_at !== null
        && $record->published_at->lte(now())
        && $record->is_active;
    $stock = $record->totalStock();
    $storeUrl = route('product.show', ['locale' => $locale, 'slug' => $record->slug]);
@endphp

<div class="grid grid-cols-1 gap-5 xl:grid-cols-4">
    @include('filament.products.overview-card')

    <div class="grid grid-cols-1 content-start gap-5 xl:col-span-3 xl:grid-cols-2">
        {{-- ===== التنظيم ===== --}}
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <h4 class="flex items-center gap-2 border-b border-gray-100 px-4 py-3 text-sm font-bold text-gray-700">
                <x-filament::icon icon="heroicon-o-building-library" class="h-4.5 w-4.5 text-gray-400"/>
                {{ __('resources.product.tabs.organization') }}
            </h4>
            <div class="flex flex-col gap-1 px-4 py-3">
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.department.label') }}</span>
                    <x-filament::badge color="info">
                        {{ $record->department?->getTranslation('name', $locale, false) ?? '—' }}
                    </x-filament::badge>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.category.label') }}</span>
                    <x-filament::badge>
                        {{ $record->category?->getTranslation('name', $locale, false) ?? '—' }}
                    </x-filament::badge>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.brand.label') }}</span>
                    <span class="text-gray-800">{{ $record->brand?->getTranslation('name', $locale, false) ?? '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.style.label') }}</span>
                    <span class="flex flex-wrap justify-end gap-1">
                        @forelse ($record->styles as $style)
                            <x-filament::badge color="gray">
                                {{ $style->getTranslation('name', $locale, false) }}
                            </x-filament::badge>
                        @empty
                            <span class="text-gray-400">—</span>
                        @endforelse
                    </span>
                </div>
            </div>
        </section>

        {{-- ===== المعلومات الأساسية ===== --}}
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <h4 class="flex items-center gap-2 border-b border-gray-100 px-4 py-3 text-sm font-bold text-gray-700">
                <x-filament::icon icon="heroicon-o-clock" class="h-4.5 w-4.5 text-gray-400"/>
                {{ __('resources.product.tabs.basic') }}
            </h4>
            <div class="flex flex-col gap-1 px-4 py-3">
                <div class="flex items-start justify-between gap-4 py-1.5 text-sm">
                    <span class="flex shrink-0 items-center gap-1.5 font-semibold text-gray-500">
                        <x-filament::icon icon="heroicon-o-swatch" class="h-4 w-4 text-gray-400"/>
                        {{ __('resources.product.fields.material') }}
                    </span>
                    <span class="text-end text-gray-800">
                        {{ $record->getTranslation('material', $locale, false) ?: '—' }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-4 py-1.5 text-sm">
                    <span class="flex shrink-0 items-center gap-1.5 font-semibold text-gray-500">
                        <x-filament::icon icon="heroicon-o-lifebuoy" class="h-4 w-4 text-gray-400"/>
                        {{ __('resources.product.fields.care_instructions') }}
                    </span>
                    <span class="text-end text-gray-800">
                        {{ $record->getTranslation('care_instructions', $locale, false) ?: '—' }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-4 py-1.5 text-sm">
                    <span class="flex shrink-0 items-center gap-1.5 font-semibold text-gray-500">
                        <x-filament::icon icon="heroicon-o-document-text" class="h-4 w-4 text-gray-400"/>
                        {{ __('resources.product.fields.description') }}
                    </span>
                    <span class="max-w-md text-end leading-relaxed text-gray-800">
                        {{ $record->getTranslation('description', $locale, false) ?: '—' }}
                    </span>
                </div>
            </div>
        </section>

        {{-- ===== المتغيّرات ===== --}}
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <h4 class="flex items-center gap-2 border-b border-gray-100 px-4 py-3 text-sm font-bold text-gray-700">
                <x-filament::icon icon="heroicon-o-cube" class="h-4.5 w-4.5 text-gray-400"/>
                {{ __('resources.product.tabs.variants') }}
                <span class="ms-auto rounded-md bg-gray-100 px-2 py-0.5 text-xs font-bold text-gray-500">
                    {{ $record->variants->count() }}
                </span>
            </h4>
            <div class="p-3">
                @include('filament.products.variants-table')
            </div>
        </section>

        {{-- ===== النشر والسيو ===== --}}
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            <h4 class="flex items-center gap-2 border-b border-gray-100 px-4 py-3 text-sm font-bold text-gray-700">
                <x-filament::icon icon="heroicon-o-globe-alt" class="h-4.5 w-4.5 text-gray-400"/>
                {{ __('resources.product.tabs.publishing') }}
            </h4>
            <div class="flex flex-col gap-1 px-4 py-3">
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="flex shrink-0 items-center gap-1.5 font-semibold text-gray-500">
                        <x-filament::icon icon="heroicon-o-link" class="h-4 w-4 text-gray-400"/>
                        {{ __('resources.product.fields.slug') }}
                    </span>
                    <a href="{{ $storeUrl }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 font-mono text-xs text-primary-600 hover:underline"
                       x-data
                       x-on:click.prevent="navigator.clipboard.writeText('{{ $record->slug }}')"
                       title="{{ __('resources.product.infolist.view_in_store') }}">
                        {{ $record->slug }}
                        <x-filament::icon icon="heroicon-o-clipboard" class="h-3.5 w-3.5 text-gray-300"/>
                    </a>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.product.infolist.views') }}</span>
                    <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-bold text-gray-600">
                        {{ number_format($record->views_count) }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.product.fields.meta_title') }}</span>
                    <span class="text-end text-gray-800">{{ $record->getTranslation('meta_title', $locale, false) ?: '—' }}</span>
                </div>
                <div class="flex items-start justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.product.fields.meta_description') }}</span>
                    <span class="max-w-md text-end text-gray-800">{{ $record->getTranslation('meta_description', $locale, false) ?: '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="flex shrink-0 items-center gap-1.5 font-semibold text-gray-500">
                        <x-filament::icon icon="heroicon-o-calendar-days" class="h-4 w-4 text-gray-400"/>
                        {{ __('resources.product.fields.published_at') }}
                    </span>
                    <span class="text-gray-800">{{ $record->published_at?->format('Y/m/d H:i') ?? '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.product.infolist.created_at') }}</span>
                    <span class="text-gray-500">{{ $record->created_at?->format('Y/m/d H:i') }}</span>
                </div>
                <div class="flex items-center justify-between gap-4 py-1.5 text-sm">
                    <span class="shrink-0 font-semibold text-gray-500">{{ __('resources.product.infolist.updated_at') }}</span>
                    <span class="text-gray-500">{{ $record->updated_at?->format('Y/m/d H:i') }}</span>
                </div>
            </div>
        </section>
    </div>
</div>
