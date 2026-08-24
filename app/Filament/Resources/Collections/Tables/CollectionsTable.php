<?php

namespace App\Filament\Resources\Collections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CollectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->state(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->label(__('resources.product.fields.name')),
                TextColumn::make('slug')->badge(),
                TextColumn::make('type')->badge()->label(__('resources.collection.label')),
                TextColumn::make('products_count')->counts('products')->label(__('resources.product.plural_label')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
