@php
    /** @var \App\Models\Product $record */
    $record = $getRecord();
@endphp

<div class="overflow-x-auto rounded-xl border border-gray-200">
    <table class="w-full text-start text-sm">
        <thead>
            <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold text-gray-500">
                <th class="px-3.5 py-2.5 text-start">{{ __('resources.variant.fields.sku') }}</th>
                <th class="px-3.5 py-2.5 text-start">{{ __('shop.size') }}</th>
                <th class="px-3.5 py-2.5 text-start">{{ __('shop.color') }}</th>
                <th class="px-3.5 py-2.5 text-start">{{ __('resources.variant.fields.price_override') }}</th>
                <th class="px-3.5 py-2.5 text-start">{{ __('resources.variant.fields.stock_quantity') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($record->variants as $variant)
                <tr class="bg-white">
                    <td class="px-3.5 py-2.5">
                        <span class="inline-flex items-center gap-1.5 font-mono text-xs text-gray-700"
                              x-data
                              x-on:click="navigator.clipboard.writeText('{{ $variant->sku }}')"
                              title="{{ __('resources.product.infolist.copy_code') }}"
                              role="button">
                            {{ $variant->sku }}
                            <x-filament::icon icon="heroicon-o-clipboard" class="h-3.5 w-3.5 text-gray-300 hover:text-gray-500"/>
                        </span>
                    </td>
                    <td class="px-3.5 py-2.5 text-gray-600">
                        {{ $variant->size?->label ?? '—' }}
                    </td>
                    <td class="px-3.5 py-2.5">
                        @if ($variant->color)
                            <span class="inline-flex items-center gap-2 text-gray-600">
                                <span class="inline-block h-4 w-4 shrink-0 rounded-full border border-gray-300"
                                      style="background-color: {{ $variant->color->hex }}"></span>
                                {{ $variant->color->getTranslation('name', app()->getLocale(), false) }}
                            </span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-3.5 py-2.5 text-gray-600">
                        {{ filled($variant->price_override) ? \App\Support\Money::format($variant->price_override) : '—' }}
                    </td>
                    <td class="px-3.5 py-2.5">
                        @if (! $variant->is_active)
                            <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-bold text-gray-400">
                                {{ __('resources.product.infolist.inactive') }}
                            </span>
                        @elseif (! $record->stock_tracking)
                            <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-bold text-gray-500">∞</span>
                        @elseif ($variant->stock_quantity === 0)
                            <span class="inline-flex items-center rounded-md bg-danger-50 px-2 py-0.5 text-xs font-bold text-danger-700">0</span>
                        @elseif ($variant->stock_quantity <= 3)
                            <span class="inline-flex items-center rounded-md bg-warning-50 px-2 py-0.5 text-xs font-bold text-warning-700">{{ $variant->stock_quantity }}</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-success-50 px-2 py-0.5 text-xs font-bold text-success-700">{{ $variant->stock_quantity }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr class="bg-white">
                    <td colspan="5" class="px-3.5 py-6 text-center text-sm text-gray-400">
                        {{ __('resources.product.infolist.no_variants') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
