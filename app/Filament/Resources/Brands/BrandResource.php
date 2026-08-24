<?php

namespace App\Filament\Resources\Brands;

use App\Filament\Components\Translatable;
use App\Filament\Resources\Brands\Pages\ManageBrands;
use App\Models\Brand;
use App\Traits\NavigationDefaultAccess;
use App\Traits\ResourceTranslation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BrandResource extends Resource
{
    use NavigationDefaultAccess;
    use ResourceTranslation;

    protected static ?string $model = Brand::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookmarkSquare;

    protected static ?int $navigationSort = 5;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.attributes');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::input('name', __('resources.brand.label'), required: true),
                TextInput::make('slug')->unique(ignoreRecord: true),
                FileUpload::make('logo')
                    ->image()->disk('public')->directory('img/brands')->visibility('public')
                    ->label(__('resources.file.label')),
                Toggle::make('is_active')->default(true)
                    ->label(__('resources.product.fields.is_active')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->state(fn (Brand $record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->label(__('resources.brand.label')),
                TextColumn::make('slug')->badge(),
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

    public static function getPages(): array
    {
        return [
            'index' => ManageBrands::route('/'),
        ];
    }
}
