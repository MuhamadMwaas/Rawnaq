<?php

namespace App\Filament\Resources\Colors;

use App\Filament\Components\Translatable;
use App\Filament\Resources\Colors\Pages\ManageColors;
use App\Models\Color;
use App\Traits\NavigationDefaultAccess;
use App\Traits\ResourceTranslation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ColorResource extends Resource
{
    use NavigationDefaultAccess;
    use ResourceTranslation;

    protected static ?string $model = Color::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.attributes');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::input('name', __('resources.color.label'), required: true),
                ColorPicker::make('hex')
                    ->label('Hex')
                    ->required()
                    ->regex('/^#[0-9A-Fa-f]{6}$/'),
                TextInput::make('code')
                    ->label(__('resources.variant.fields.sku').' '.__('resources.color.label'))
                    ->length(3)
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText(__('resources.color.code_hint')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ColorColumn::make('hex')->label('Hex')->copyable(),
                TextColumn::make('name')
                    ->state(fn (Color $record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->label(__('resources.color.label')),
                TextColumn::make('code')->badge(),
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
            'index' => ManageColors::route('/'),
        ];
    }
}
