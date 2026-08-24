<?php

namespace App\Filament\Resources\Banners;

use App\Enums\BannerPosition;
use App\Filament\Components\Translatable;
use App\Filament\Resources\Banners\Pages\ManageBanners;
use App\Models\Banner;
use App\Traits\NavigationDefaultAccess;
use App\Traits\ResourceTranslation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    use NavigationDefaultAccess;
    use ResourceTranslation;

    protected static ?string $model = Banner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.content');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->schema([
                    Translatable::input('title', __('resources.product.fields.name')),
                    Translatable::input('subtitle', __('shop.subject')),
                ]),
                FileUpload::make('image')
                    ->image()->required()
                    ->disk('public')->directory('img/banners')->visibility('public')
                    ->label(__('resources.file.label')),
                FileUpload::make('image_mobile')
                    ->image()->disk('public')->directory('img/banners')->visibility('public')
                    ->label(__('resources.banner.fields.image_mobile')),
                TextInput::make('link_url')->url()->label(__('resources.banner.fields.link_url')),
                Grid::make(2)->schema([
                    Select::make('position')
                        ->options(collect(BannerPosition::cases())->mapWithKeys(fn ($p) => [$p->value => $p->getLabel()]))
                        ->required()->default(BannerPosition::HomeHero->value)
                        ->label(__('resources.banner.fields.position')),
                    TextInput::make('sort_order')->numeric()->default(0)->label(__('common.sort')),
                ]),
                Grid::make(3)->schema([
                    DateTimePicker::make('starts_at')->label(__('resources.order.fields.from')),
                    DateTimePicker::make('ends_at')->label(__('resources.order.fields.until')),
                    Toggle::make('is_active')->default(true)
                        ->label(__('resources.product.fields.is_active')),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->state(fn (Banner $record) => $record->getTranslation('title', app()->getLocale(), false))
                    ->label(__('resources.product.fields.name'))
                    ->searchable(query: fn ($query, $search) => $query->where('title', 'like', "%{$search}%")),
                TextColumn::make('position')
                    ->badge()
                    ->formatStateUsing(fn (BannerPosition $state) => $state->getLabel())
                    ->label(__('resources.banner.fields.position')),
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
            'index' => ManageBanners::route('/'),
        ];
    }
}
