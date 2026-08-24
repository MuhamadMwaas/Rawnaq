<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('resources.product.fields.name'))
                    ->state(fn (Category $record) => str_repeat('— ', max(0, $record->parent_id !== null ? 1 : 0)).$record->getTranslation('name', app()->getLocale(), false))
                    ->searchable(query: fn ($query, $search) => $query->where('name', 'like', "%{$search}%")),
                TextColumn::make('code')->badge()->label(__('resources.category.fields.code')),
                TextColumn::make('department.name')
                    ->label(__('resources.department.label'))
                    ->state(fn (Category $record) => $record->department?->getTranslation('name', app()->getLocale(), false)),
                TextInputColumn::make('sort_order')->label(__('common.sort'))->sortable(),
                ToggleColumn::make('is_active')->label(__('resources.product.fields.is_active')),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->label(__('resources.department.label'))
                    ->relationship('department', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false)),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }
}
