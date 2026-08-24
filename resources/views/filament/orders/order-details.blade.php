@php
    /** @var \App\Models\Order $record */
    $record = $getRecord();

    $locale = app()->getLocale();
    $waUrl = app(\App\Services\WhatsappOrderService::class)->buildUrl($record);

    // Status badge tint (Filament color name → tailwind classes)
    $statusTint = match ($record->status->getColor()) {
        'warning' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'info' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'danger' => 'bg-red-50 text-red-700 ring-red-200',
        default => 'bg-gray-100 text-gray-700 ring-gray-200',
    };

    // Snapshot rows carry only the color name — resolve the swatch hex
    // from the catalog when the name still matches a color.
    $itemHex = function (?string $colorName) use ($locale): ?string {
        if (blank($colorName)) {
            return null;
        }

        return \App\Models\Color::query()->where("name->{$locale}", $colorName)->value('hex');
    };

    // Linkify plain URLs inside the saved WhatsApp message.
    $linkified = preg_replace_callback(
        '/(https?:\/\/[^\s]+)/',
        fn ($m) => '<a href="'.$m[1].'" target="_blank" rel="noopener" class="font-semibold text-blue-600 hover:underline">'.$m[1].'</a>',
        e($record->whatsapp_message),
    );
@endphp

<div class="flex flex-col gap-5">
    {{-- ===== شريط الرقم والحالة والتاريخ ===== --}}
    <div class="grid grid-cols-1 divide-y rounded-xl border border-gray-200 bg-white sm:grid-cols-3 sm:divide-x sm:divide-y-0 rtl:sm:divide-x-reverse">
        <div class="flex flex-col items-center gap-1.5 px-4 py-4">
            <span class="text-xs font-semibold text-gray-500">{{ __('resources.order.fields.number') }}</span>
            <button type="button" x-data
                    x-on:click="navigator.clipboard.writeText('{{ $record->order_number }}')"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 font-mono text-sm font-bold text-emerald-700 transition hover:bg-emerald-100"
                    title="{{ __('resources.product.infolist.copy_code') }}">
                {{ $record->order_number }}
                <x-filament::icon icon="heroicon-o-clipboard" class="h-4 w-4 text-emerald-500"/>
            </button>
        </div>
        <div class="flex flex-col items-center gap-1.5 px-4 py-4">
            <span class="text-xs font-semibold text-gray-500">{{ __('shop.order_status') }}</span>
            <span class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-bold ring-1 {{ $statusTint }}">
                <x-filament::icon icon="heroicon-o-clock" class="h-4 w-4"/>
                {{ $record->status->getLabel() }}
            </span>
        </div>
        <div class="flex flex-col items-center gap-1.5 px-4 py-4">
            <span class="text-xs font-semibold text-gray-500">{{ __('shop.order_date') }}</span>
            <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-gray-700">
                <x-filament::icon icon="heroicon-o-calendar-days" class="h-4 w-4 text-gray-400"/>
                {{ $record->created_at?->format('Y/m/d H:i') }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        {{-- ===== عمود المحتوى (يمين في RTL) ===== --}}
        <div class="flex flex-col gap-5 xl:col-span-2">
            {{-- قطع الطلب --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                <h4 class="flex items-center gap-2.5 border-b border-gray-100 px-4 py-3.5 text-sm font-bold text-gray-800">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-filament::icon icon="heroicon-o-shopping-cart" class="h-4.5 w-4.5"/>
                    </span>
                    {{ __('shop.order_items_snapshot') }}
                </h4>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-blue-50/70 text-xs font-semibold text-gray-600">
                                <th class="px-4 py-2.5 text-start">{{ __('resources.product.fields.name') }}</th>
                                <th class="px-4 py-2.5 text-start">{{ __('shop.code') }}</th>
                                <th class="px-4 py-2.5 text-start">{{ __('shop.size') }}</th>
                                <th class="px-4 py-2.5 text-start">{{ __('shop.color') }}</th>
                                <th class="px-4 py-2.5 text-start">{{ __('resources.product.fields.price') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($record->items as $item)
                                @php($hex = $itemHex($item->colorName()))
                                <tr>
                                    <td class="px-4 py-3 font-bold text-gray-800">{{ $item->product_name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 font-mono text-xs font-bold text-emerald-700">
                                            {{ $item->product_code }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $item->size_label ?? '—' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-2 text-gray-600">
                                            @if ($item->colorName())
                                                <span class="inline-block h-4.5 w-4.5 shrink-0 rounded-full border border-gray-300"
                                                      style="background-color: {{ $hex ?? '#d6d3d1' }}"></span>
                                                {{ $item->colorName() }}
                                            @else
                                                —
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">{{ \App\Support\Money::format($item->unit_price) }}</td>
                                </tr>
                                <tr class="bg-gray-50/50">
                                    <td colspan="3" class="px-4 py-2.5">
                                        <span class="inline-flex items-center gap-2 text-xs text-gray-500">
                            <span class="font-semibold">{{ __('shop.quantity') }}:</span>
                                            <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-md bg-blue-50 px-1.5 text-xs font-bold text-blue-700">
                                                {{ $item->quantity }}
                                            </span>
                                        </span>
                                    </td>
                                    <td colspan="2" class="px-4 py-2.5">
                                        <span class="inline-flex items-center gap-2 text-xs text-gray-500">
                                            <span class="font-semibold">SKU:</span>
                                            <span class="font-mono text-gray-700">{{ $item->sku ?? '—' }}</span>
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-400">—</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-blue-50/70">
                                <td colspan="3" class="px-4 py-3 text-sm font-bold text-blue-900">{{ __('shop.total') }}</td>
                                <td colspan="2" class="px-4 py-3 text-end text-base font-extrabold text-blue-900">
                                    {{ \App\Support\Money::format($record->grand_total) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            {{-- رسالة الواتساب --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                <div class="border-b border-gray-100 px-4 py-3.5">
                    <h4 class="flex items-center gap-2.5 text-sm font-bold text-gray-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                            <x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="h-4.5 w-4.5"/>
                        </span>
                        {{ __('resources.order.fields.whatsapp_message') }}
                    </h4>
                    <p class="mt-1 ps-10.5 text-xs text-gray-400">{{ __('resources.order.message_hint') }}</p>
                </div>

                <div class="px-4 py-4">
                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 px-4 py-3.5 text-sm leading-relaxed text-gray-700"
                         x-data
                         x-on:click="navigator.clipboard.writeText(@js($record->whatsapp_message))"
                         title="{{ __('resources.product.infolist.copy_code') }}"
                         role="button">
                        <span class="whitespace-pre-line">{!! $linkified !!}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-4 py-3">
                    <span class="inline-flex items-center gap-2 text-xs text-gray-500">
                        {{ __('resources.order.fields.confirmed_at') }}
                        <span class="inline-flex items-center gap-1 text-sm font-semibold text-gray-700">
                            <x-filament::icon icon="heroicon-o-calendar-days" class="h-4 w-4 text-gray-400"/>
                            {{ $record->confirmed_at?->format('Y/m/d H:i') ?? '—' }}
                        </span>
                    </span>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-3.5 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-600">
                        <x-filament::icon icon="heroicon-o-chat-bubble-left-ellipsis" class="h-4.5 w-4.5"/>
                        {{ __('resources.order.actions.reopen_whatsapp') }}
                    </a>
                </div>
            </section>
        </div>

        {{-- ===== العمود الجانبي (يسار في RTL) ===== --}}
        <div class="flex flex-col gap-5">
            {{-- بيانات العميل --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                <h4 class="flex items-center gap-2.5 border-b border-gray-100 px-4 py-3.5 text-sm font-bold text-gray-800">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-filament::icon icon="heroicon-o-user" class="h-4.5 w-4.5"/>
                    </span>
                    {{ __('resources.order.fields.customer') }}
                </h4>
                <div class="divide-y divide-gray-50">
                    @foreach ([
                        ['icon' => 'heroicon-o-user', 'label' => __('shop.full_name'), 'value' => $record->customer_name],
                        ['icon' => 'heroicon-o-phone', 'label' => __('shop.phone_number'), 'value' => $record->customer_phone],
                        ['icon' => 'heroicon-o-building-office-2', 'label' => __('shop.city'), 'value' => $record->customer_city],
                        ['icon' => 'heroicon-o-map-pin', 'label' => __('shop.address'), 'value' => $record->customer_address],
                        ['icon' => 'heroicon-o-pencil-square', 'label' => __('shop.notes'), 'value' => $record->notes],
                        ['icon' => 'heroicon-o-user-circle', 'label' => __('resources.user.label'), 'value' => $record->user?->name ?? __('resources.order.guest')],
                    ] as $row)
                        <div class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                            <span class="flex shrink-0 items-center gap-2.5 font-semibold text-gray-500">
                                <x-filament::icon :icon="$row['icon']" class="h-4.5 w-4.5 text-gray-400"/>
                                {{ $row['label'] }}
                            </span>
                            <span class="text-end font-medium text-gray-800">{{ $row['value'] ?: '—' }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- الإجمالي --}}
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                <h4 class="flex items-center gap-2.5 border-b border-gray-100 px-4 py-3.5 text-sm font-bold text-gray-800">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <x-filament::icon icon="heroicon-o-calculator" class="h-4.5 w-4.5"/>
                    </span>
                    {{ __('shop.total') }}
                </h4>

                <div class="grid grid-cols-4 divide-x divide-gray-100 rtl:divide-x-reverse px-2 py-4">
                    <div class="flex flex-col items-center gap-1.5 px-1 text-center">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <x-filament::icon icon="heroicon-o-banknotes" class="h-4.5 w-4.5"/>
                        </span>
                        <span class="text-[11px] font-semibold leading-tight text-gray-500">{{ __('shop.subtotal') }}</span>
                        <span class="text-sm font-extrabold text-gray-900">{{ \App\Support\Money::format($record->subtotal) }}</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5 px-1 text-center">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                            <x-filament::icon icon="heroicon-o-truck" class="h-4.5 w-4.5"/>
                        </span>
                        <span class="text-[11px] font-semibold leading-tight text-gray-500">{{ __('shop.shipping') }}</span>
                        <span class="text-[11px] font-semibold leading-snug text-gray-600">{{ __('shop.shipping_note') }}</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5 px-1 text-center">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                            <x-filament::icon icon="heroicon-o-tag" class="h-4.5 w-4.5"/>
                        </span>
                        <span class="text-[11px] font-semibold leading-tight text-gray-500">{{ __('shop.offers_only') }}</span>
                        <span class="text-sm font-extrabold text-gray-900">{{ \App\Support\Money::format($record->discount_total) }}</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5 px-1 text-center">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                            <x-filament::icon icon="heroicon-o-calculator" class="h-4.5 w-4.5"/>
                        </span>
                        <span class="text-[11px] font-semibold leading-tight text-gray-500">{{ __('shop.total') }}</span>
                        <span class="text-sm font-extrabold text-emerald-600">{{ \App\Support\Money::format($record->grand_total) }}</span>
                    </div>
                </div>

                <div class="mx-4 mb-4 flex items-center justify-between gap-3 rounded-lg bg-emerald-50 px-3.5 py-2.5">
                    <span class="flex items-center gap-2 text-[11px] font-semibold leading-snug text-gray-600">
                        <x-filament::icon icon="heroicon-o-information-circle" class="h-4.5 w-4.5 shrink-0 text-emerald-500"/>
                        {{ __('shop.shipping_city_note') }}
                    </span>
                    <span class="shrink-0 text-sm font-extrabold text-emerald-600">
                        {{ \App\Support\Money::format($record->shipping_total) }}
                    </span>
                </div>
            </section>
        </div>
    </div>
</div>
