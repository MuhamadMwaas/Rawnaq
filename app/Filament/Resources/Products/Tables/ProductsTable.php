<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use App\Models\Setting;
use App\Support\Money;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('primary_image')
                    ->label('')
                    ->state(fn (Product $record) => $record->primaryImage()?->urlFile())
                    ->circular(false)
                    ->width(48)->height(64),
                TextColumn::make('code')
                    ->label(__('resources.product.fields.code'))
                    ->searchable()->sortable()->badge()->copyable(),
                TextColumn::make('name')
                    ->label(__('resources.product.fields.name'))
                    ->state(fn (Product $record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->searchable(query: fn (Builder $query, string $search) => $query->where('name', 'like', "%{$search}%"))
                    ->sortable()
                    ->limit(40),
                TextColumn::make('category.name')
                    ->label(__('resources.category.label'))
                    ->state(fn (Product $record) => $record->category?->getTranslation('name', app()->getLocale(), false)),
                TextColumn::make('effective_price')
                    ->label(__('resources.product.fields.price'))
                    ->state(fn (Product $record) => Money::format($record->effectivePrice()))
                    ->description(fn (Product $record) => $record->isOnSale()
                        ? '↓ '.Money::format($record->price)
                        : null)
                    // Sort by the SQL-level effective price (sale window aware).
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderByRaw(
                        '(CASE WHEN sale_price IS NOT NULL AND (sale_starts_at IS NULL OR sale_starts_at <= ?) AND (sale_ends_at IS NULL OR sale_ends_at >= ?) THEN sale_price ELSE price END) '.$direction,
                        [now(), now()],
                    )),
                TextColumn::make('stock')
                    ->label(__('resources.variant.fields.stock_quantity'))
                    ->state(fn (Product $record) => $record->totalStock() ?? '∞')
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state === '∞' => 'gray',
                        (int) $state === 0 => 'danger',
                        (int) $state <= 3 => 'warning',
                        default => 'success',
                    }),
                IconColumn::make('is_on_sale')
                    ->label(__('resources.product.on_sale'))
                    ->state(fn (Product $record) => $record->isOnSale())
                    ->boolean(),
                ToggleColumn::make('is_active')
                    ->label(__('resources.product.fields.is_active')),
                IconColumn::make('published')
                    ->label(__('resources.product.fields.published_at'))
                    ->state(fn (Product $record) => $record->published_at !== null && $record->published_at->lte(now()) && $record->is_active)
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->label(__('resources.department.label'))
                    ->relationship('department', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->preload(),
                SelectFilter::make('category')
                    ->label(__('resources.category.label'))
                    ->relationship('category', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->searchable()->preload(),
                Filter::make('on_sale')
                    ->label(__('resources.product.on_sale'))
                    ->query(fn (Builder $q) => $q->onSale()),
                Filter::make('low_stock')
                    ->label(__('widgets.low_stock'))
                    ->query(fn (Builder $q) => $q->where('stock_tracking', true)
                        ->whereHas('variants', fn ($v) => $v->whereBetween('stock_quantity', [0, (int) Setting::get('low_stock_threshold', 3)]))),
            ])
            ->groups([
                Group::make('department_id')
                    ->label(__('resources.department.label'))
                    ->getTitleFromRecordUsing(fn (Product $record) => $record->department?->getTranslation('name', app()->getLocale(), false) ?? '—')
                    ->collapsible(),
                Group::make('category_id')
                    ->label(__('resources.category.label'))
                    ->getTitleFromRecordUsing(fn (Product $record) => $record->category?->getTranslation('name', app()->getLocale(), false) ?? '—')
                    ->collapsible(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalWidth(Width::SevenExtraLarge)
                    ->modalHeading(__('resources.product.infolist.heading'))
                    ->modalDescription(__('resources.product.infolist.subheading')),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
