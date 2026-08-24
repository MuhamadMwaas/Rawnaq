<?php

namespace App\Filament\Resources\Departments;

use App\Filament\Components\Translatable;
use App\Filament\Resources\Departments\Pages\ManageDepartments;
use App\Models\Department;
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
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class DepartmentResource extends Resource
{
    use NavigationDefaultAccess;
    use ResourceTranslation;

    protected static ?string $model = Department::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.attributes');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::input('name', __('resources.department.label'), required: true),
                TextInput::make('slug')
                    ->label(__('resources.product.fields.slug'))
                    ->required()
                    ->unique(ignoreRecord: true),
                FileUpload::make('image')
                    ->label(__('resources.file.label'))
                    ->image()->disk('public')->directory('img/departments')->visibility('public'),
                TextInput::make('sort_order')
                    ->numeric()->default(0)
                    ->label(__('common.sort')),
                Toggle::make('is_active')
                    ->label(__('resources.product.fields.is_active'))
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('resources.department.label'))
                    ->state(fn (Department $record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->searchable(query: fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
                    ->sortable(),
                TextColumn::make('slug')->badge(),
                TextInputColumn::make('sort_order')->label(__('common.sort'))->sortable(),
                ToggleColumn::make('is_active')->label(__('resources.product.fields.is_active')),
                TextColumn::make('categories_count')->counts('categories')->label(__('resources.category.plural_label')),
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
            'index' => ManageDepartments::route('/'),
        ];
    }
}
