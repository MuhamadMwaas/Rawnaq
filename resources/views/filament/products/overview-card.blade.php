@php
    /** @var \App\Models\Product $record */
    $record = $getRecord();

    $isPublished = $record->published_at !== null
        && $record->published_at->lte(now())
        && $record->is_active;

    $image = $record->primaryImage()?->urlFile() ?? \App\Support\Media::DEFAULT_IMAGE;

    $stock = $record->totalStock();
@endphp

<div class="flex flex-col gap-5">
    {{-- الصورة الرئيسية --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
        <img src="{{ $image }}" alt="{{ $record->getTranslation('name', 'ar', false) }}"
             class="aspect-[4/3] w-full object-cover">
    </div>

    {{-- الكود + حالة التفعيل --}}
    <div class="flex items-center justify-between gap-2">
        <span class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-2.5 py-1.5 text-xs font-bold tracking-wide text-gray-600"
              x-data
              x-on:click="navigator.clipboard.writeText('{{ $record->code }}')"
              title="{{ __('resources.product.infolist.copy_code') }}"
              role="button">
            {{ $record->code }}
            <x-filament::icon
                icon="heroicon-o-clipboard"
                class="h-3.5 w-3.5 text-gray-400"
            />
        </span>

        <x-filament::badge :color="$record->is_active ? 'success' : 'danger'" class="shrink-0">
            {{ $record->is_active ? __('resources.product.infolist.active') : __('resources.product.infolist.inactive') }}
        </x-filament::badge>
    </div>

    {{-- الاسم والوصف القصير --}}
    <div>
        <h3 class="text-xl leading-snug font-extrabold text-gray-950">
            {{ $record->getTranslation('name', app()->getLocale(), false) }}
        </h3>
        <p class="mt-1.5 text-sm leading-relaxed text-gray-500">
            {{ $record->getTranslation('short_description', app()->getLocale(), false) ?: __('resources.product.infolist.no_description') }}
        </p>
    </div>

    {{-- بطاقة السعر --}}
    <div class="rounded-2xl bg-gray-50 p-4 ring-1 ring-gray-100">
        <p class="text-xs font-semibold text-gray-500">{{ __('resources.product.fields.price') }}</p>
        <p class="mt-1 text-2xl font-extrabold text-gray-950">
            {{ \App\Support\Money::format($record->effectivePrice()) }}
        </p>

        @if ($record->isOnSale())
            <div class="mt-2 flex items-center gap-2">
                <span class="text-sm text-gray-400 line-through">
                    {{ \App\Support\Money::format($record->price) }}
                </span>
                <x-filament::badge color="danger" size="xs">
                    −{{ $record->discountPercent() }}%
                </x-filament::badge>
            </div>
        @endif

        @if (filled($record->cost_price))
            <p class="mt-3 border-t border-gray-200 pt-2.5 text-xs text-gray-400">
                {{ __('resources.product.fields.cost_price') }}:
                {{ \App\Support\Money::format($record->cost_price) }}
            </p>
        @endif
    </div>

    {{-- بلاطات الحالة --}}
    <div class="mt-auto grid grid-cols-1 gap-2.5">
        {{-- الظهور والبيع --}}
        <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-3.5 py-3">
            <span class="flex items-center gap-2.5 text-sm font-semibold text-gray-600">
                <span class="{{ $isPublished ? 'bg-success-50 text-success-600' : 'bg-gray-100 text-gray-400' }} flex h-8 w-8 items-center justify-center rounded-lg">
                    <x-filament::icon icon="heroicon-o-eye" class="h-4.5 w-4.5"/>
                </span>
                {{ __('resources.product.infolist.visibility') }}
            </span>
            <span class="{{ $isPublished ? 'text-success-600' : 'text-warning-600' }} text-sm font-bold">
                {{ $isPublished ? __('resources.product.infolist.published') : __('resources.product.infolist.draft') }}
            </span>
        </div>

        {{-- عليه عرض --}}
        <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-3.5 py-3">
            <span class="flex items-center gap-2.5 text-sm font-semibold text-gray-600">
                <span class="{{ $record->isOnSale() ? 'bg-danger-50 text-danger-600' : 'bg-gray-100 text-gray-400' }} flex h-8 w-8 items-center justify-center rounded-lg">
                    <x-filament::icon icon="heroicon-o-tag" class="h-4.5 w-4.5"/>
                </span>
                {{ __('resources.product.on_sale') }}
            </span>
            <span class="{{ $record->isOnSale() ? 'text-danger-600' : 'text-gray-400' }} text-sm font-bold">
                {{ $record->isOnSale()
                    ? __('common.yes').' −'.$record->discountPercent().'%'
                    : __('common.no') }}
            </span>
        </div>

        {{-- المخزون --}}
        <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-3.5 py-3">
            <span class="flex items-center gap-2.5 text-sm font-semibold text-gray-600">
                <span class="{{ $record->stock_tracking && $stock === 0 ? 'bg-danger-50 text-danger-600' : 'bg-gray-100 text-gray-400' }} flex h-8 w-8 items-center justify-center rounded-lg">
                    <x-filament::icon icon="heroicon-o-cube" class="h-4.5 w-4.5"/>
                </span>
                {{ __('resources.product.infolist.total_stock') }}
            </span>
            <span class="{{ \App\Filament\Resources\Products\Schemas\ProductInfolist::stockColor($record) }} text-sm font-bold">
                {{ $record->stock_tracking ? $stock : __('resources.product.infolist.unlimited_stock') }}
            </span>
        </div>

        {{-- مميز في الرئيسية --}}
        <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-3.5 py-3">
            <span class="flex items-center gap-2.5 text-sm font-semibold text-gray-600">
                <span class="{{ $record->is_featured ? 'bg-warning-50 text-warning-600' : 'bg-gray-100 text-gray-400' }} flex h-8 w-8 items-center justify-center rounded-lg">
                    <x-filament::icon icon="heroicon-o-star" class="h-4.5 w-4.5"/>
                </span>
                {{ __('resources.product.fields.is_featured') }}
            </span>
            <span class="{{ $record->is_featured ? 'text-warning-600' : 'text-gray-400' }} text-sm font-bold">
                {{ $record->is_featured ? __('common.yes') : __('common.no') }}
            </span>
        </div>
    </div>
</div>
