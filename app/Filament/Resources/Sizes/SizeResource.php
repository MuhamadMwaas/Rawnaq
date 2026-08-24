<?php

namespace App\Filament\Resources\Sizes;

use App\Enums\SizeGroup;
use App\Filament\Resources\Sizes\Pages\ManageSizes;
use App\Models\Size;
use App\Traits\NavigationDefaultAccess;
use App\Traits\ResourceTranslation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SizeResource extends Resource
{
    use NavigationDefaultAccess;
    use ResourceTranslation;

    protected static ?string $model = Size::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsPointingOut;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.attributes');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('group')
                    ->label(__('resources.size.group_label'))
                    ->options(collect(SizeGroup::cases())->mapWithKeys(fn ($g) => [$g->value => $g->getLabel()]))
                    ->required()
                    ->default('alpha'),
                TextInput::make('label')
                    ->label(__('resources.size.label'))
                    ->required()->maxLength(30),
                TextInput::make('sort_order')
                    ->numeric()->default(0)
                    ->label(__('common.sort')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('group')->badge()->label(__('resources.size.group_label'))
                    ->formatStateUsing(fn (SizeGroup $state) => $state->getLabel()),
                TextColumn::make('label')->label(__('resources.size.label'))->sortable(),
                TextColumn::make('sort_order')->label(__('common.sort'))->sortable(),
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

    public static function getPages(): array
    {
        return [
            'index' => ManageSizes::route('/'),
        ];
    }
}
