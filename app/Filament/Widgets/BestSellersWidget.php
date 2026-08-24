<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\OrderItem;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class BestSellersWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = null;

    public function getHeading(): string
    {
        return __('widgets.best_sellers_month');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                OrderItem::query()
                    ->selectRaw('product_id, MAX(product_name) as product_name, MAX(product_code) as product_code, SUM(quantity) as total_qty')
                    ->whereHas('order', fn ($q) => $q->whereIn('status', [OrderStatus::Confirmed->value, OrderStatus::Delivered->value])
                        ->whereMonth('orders.created_at', now()->month))
                    ->groupBy('product_id')
                    ->orderByDesc('total_qty')
                    ->limit(8)
            )
            ->columns([
                TextColumn::make('product_code')->badge()->label(__('shop.code')),
                TextColumn::make('product_name')->label(__('resources.product.fields.name')),
                TextColumn::make('total_qty')->label(__('widgets.sold_count'))->sortable(),
            ])
            ->paginated(false);
    }
}
