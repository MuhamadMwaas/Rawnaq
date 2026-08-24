<?php

namespace App\Filament\Widgets;

use App\Models\ProductVariant;
use App\Models\Setting;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function getHeading(): string
    {
        return __('widgets.low_stock');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ProductVariant::query()
                    ->where('is_active', true)
                    ->whereHas('product', fn ($q) => $q->where('stock_tracking', true))
                    ->where('stock_quantity', '<=', (int) Setting::get('low_stock_threshold', 3))
                    ->with(['product', 'size', 'color'])
                    ->orderBy('stock_quantity')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('sku')->badge()->label(__('resources.variant.fields.sku')),
                TextColumn::make('product.code')->label(__('shop.code')),
                TextColumn::make('product.name')
                    ->state(fn ($record) => $record->product?->getTranslation('name', app()->getLocale(), false))
                    ->label(__('resources.product.fields.name')),
                TextColumn::make('size.label')->label(__('shop.size'))->placeholder('—'),
                TextColumn::make('color.name')
                    ->state(fn ($record) => $record->color?->getTranslation('name', app()->getLocale(), false))
                    ->label(__('shop.color'))
                    ->placeholder('—'),
                TextColumn::make('stock_quantity')
                    ->label(__('resources.variant.fields.stock_quantity'))
                    ->badge()
                    ->color(fn ($state) => $state == 0 ? 'danger' : 'warning'),
            ])
            ->paginated(false);
    }
}
