<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Components\Translatable;
use App\Models\Category;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('product')
                    ->tabs([
                        // ===== الأساسيات: تبويبات لغوية جنباً إلى جنب (spec §11) =====
                        Tab::make(__('resources.product.tabs.basic'))->schema([
                            Grid::make(2)->schema([
                                TextInput::make('slug')
                                    ->label(__('resources.product.fields.slug'))
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(190)
                                    ->helperText(__('resources.product.slug_hint'))
                                    ->columnSpan(1),
                            ]),
                            Translatable::input('name', __('resources.product.fields.name'), required: true),
                            Translatable::textarea('short_description', __('resources.product.fields.short_description'), rows: 2),
                            Translatable::textarea('description', __('resources.product.fields.description'), rows: 6),
                            Translatable::input('material', __('resources.product.fields.material')),
                            Translatable::input('care_instructions', __('resources.product.fields.care_instructions')),
                        ]),

                        // ===== التنظيم =====
                        Tab::make(__('resources.product.tabs.organization'))->schema([
                            Select::make('department_id')
                                ->label(__('resources.department.label'))
                                ->relationship('department', 'name')
                                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                                ->required()
                                ->live()
                                ->columnSpanFull(),
                            Select::make('category_id')
                                ->label(__('resources.category.label'))
                                ->options(fn (callable $get) => Category::query()
                                    ->where('department_id', $get('department_id'))
                                    ->orderBy('sort_order')
                                    ->get()
                                    ->mapWithKeys(fn ($c) => [$c->id => $c->getTranslation('name', app()->getLocale(), false).' ('.$c->code.')'])
                                    ->all())
                                ->required()
                                ->searchable()
                                ->preload(),
                            Select::make('brand_id')
                                ->label(__('resources.brand.label'))
                                ->relationship('brand', 'name')
                                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                                ->searchable()->preload(),
                            Select::make('styles')
                                ->label(__('resources.style.plural_label'))
                                ->relationship('styles', 'name')
                                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                                ->multiple()
                                ->preload(),
                            Toggle::make('is_featured')
                                ->label(__('resources.product.fields.is_featured')),
                        ]),

                        // ===== التسعير =====
                        Tab::make(__('resources.product.tabs.pricing'))->schema([
                            Grid::make(2)->schema([
                                TextInput::make('price')
                                    ->label(__('resources.product.fields.price'))
                                    ->numeric()->minValue(0)->required(),
                                TextInput::make('sale_price')
                                    ->label(__('resources.product.fields.sale_price'))
                                    ->numeric()->minValue(0),
                                DateTimePicker::make('sale_starts_at')
                                    ->label(__('resources.product.fields.sale_starts_at')),
                                DateTimePicker::make('sale_ends_at')
                                    ->label(__('resources.product.fields.sale_ends_at')),
                                TextInput::make('cost_price')
                                    ->label(__('resources.product.fields.cost_price'))
                                    ->numeric()->minValue(0),
                                Toggle::make('stock_tracking')
                                    ->label(__('resources.product.fields.stock_tracking'))
                                    ->default(true)
                                    ->helperText(__('resources.product.stock_tracking_hint')),
                            ]),
                        ]),

                        // ===== المتغيّرات =====
                        Tab::make(__('resources.product.tabs.variants'))->schema([
                            Repeater::make('variants')
                                ->relationship()
                                ->schema([
                                    Select::make('size_id')
                                        ->label(__('resources.size.label'))
                                        ->relationship('size', 'label')
                                        ->searchable()->preload(),
                                    Select::make('color_id')
                                        ->label(__('resources.color.label'))
                                        ->relationship('color', 'name')
                                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                                        ->searchable()->preload(),
                                    TextInput::make('price_override')
                                        ->label(__('resources.variant.fields.price_override'))
                                        ->numeric()->minValue(0),
                                    TextInput::make('stock_quantity')
                                        ->label(__('resources.variant.fields.stock_quantity'))
                                        ->numeric()->default(0)->minValue(0),
                                    Toggle::make('is_active')
                                        ->label(__('common.yes'))
                                        ->default(true),
                                ])
                                ->columns(5)
                                ->itemLabel(fn (array $state): string => __('resources.variant.label').' #'.($state['sku'] ?? '')),
                        ]),

                        // ===== الصور (عبر موديل File) =====
                        Tab::make(__('resources.product.tabs.images'))->schema([
                            FileUpload::make('gallery')
                                ->label(__('resources.file.fields.gallery'))
                                ->image()
                                ->imageEditor()
                                ->multiple()
                                ->maxFiles(10)
                                ->maxSize(5120)
                                ->disk('public')
                                ->directory('img/products')
                                ->visibility('public')
                                ->reorderable()
                                ->helperText(__('resources.file.gallery_hint'))
                                ->columnSpanFull(),
                        ]),

                        // ===== السيو + النشر =====
                        Tab::make(__('resources.product.tabs.publishing'))->schema([
                            Translatable::input('meta_title', __('resources.product.fields.meta_title')),
                            Translatable::textarea('meta_description', __('resources.product.fields.meta_description'), rows: 3),
                            Fieldset::make(__('resources.product.tabs.publishing'))->schema([
                                Toggle::make('is_active')->label(__('resources.product.fields.is_active'))->default(true),
                                DateTimePicker::make('published_at')
                                    ->label(__('resources.product.fields.published_at'))
                                    ->helperText(__('resources.product.published_hint')),
                            ]),
                        ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
