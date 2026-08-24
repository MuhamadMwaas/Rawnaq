<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Components\Translatable;
use App\Filament\Resources\Pages\Pages\ManagePages;
use App\Models\Page;
use App\Traits\NavigationDefaultAccess;
use App\Traits\ResourceTranslation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    use NavigationDefaultAccess;
    use ResourceTranslation;

    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.content');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    Translatable::input('title', __('resources.product.fields.name'), required: true),
                    TextInput::make('slug')->unique(ignoreRecord: true),
                ]),
                Translatable::richText('body', __('resources.page.fields.body')),
                Toggle::make('is_active')->default(true)
                    ->label(__('resources.product.fields.is_active')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->state(fn (Page $record) => $record->getTranslation('title', app()->getLocale(), false))
                    ->label(__('resources.product.fields.name')),
                TextColumn::make('slug')->badge(),
                ToggleColumn::make('is_active')->label(__('resources.product.fields.is_active')),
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

    public static function getPages(): array
    {
        return [
            'index' => ManagePages::route('/'),
        ];
    }
}
