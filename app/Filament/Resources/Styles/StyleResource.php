<?php

namespace App\Filament\Resources\Styles;

use App\Filament\Components\Translatable;
use App\Filament\Resources\Styles\Pages\ManageStyles;
use App\Models\Style;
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
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StyleResource extends Resource
{
    use NavigationDefaultAccess;
    use ResourceTranslation;

    protected static ?string $model = Style::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.attributes');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::input('name', __('resources.style.label'), required: true),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Toggle::make('is_active')->default(true)
                    ->label(__('resources.product.fields.is_active')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->state(fn (Style $record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->searchable(query: fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
                    ->label(__('resources.style.label')),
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
            'index' => ManageStyles::route('/'),
        ];
    }
}
