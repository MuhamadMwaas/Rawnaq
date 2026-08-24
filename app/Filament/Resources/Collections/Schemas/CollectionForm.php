<?php

namespace App\Filament\Resources\Collections\Schemas;

use App\Enums\CollectionType;
use App\Filament\Components\Translatable;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class CollectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::input('name', __('resources.product.fields.name'), required: true),
                TextInput::make('slug')->unique(ignoreRecord: true),
                Translatable::textarea('description', __('resources.product.fields.description'), rows: 2),
                Select::make('type')
                    ->options(collect(CollectionType::cases())->mapWithKeys(fn ($t) => [$t->value => $t->getLabel()]))
                    ->required()
                    ->default(CollectionType::Manual->value)
                    ->live()
                    ->label(__('resources.collection.label')),
                // Automatic collections pick products by rule (spec §4).
                Fieldset::make(__('resources.collection.fields.rules'))
                    ->visible(fn (callable $get) => $get('type') === CollectionType::Automatic->value)
                    ->schema([
                        Select::make('rules.kind')
                            ->options([
                                'offers' => __('shop.offers_page_title'),
                                'new_arrivals' => __('shop.new_arrivals_title'),
                                'best_sellers' => __('shop.best_sellers'),
                            ])
                            ->required()
                            ->default('new_arrivals'),
                    ]),
                FileUpload::make('image')->image()->disk('public')->directory('img/collections')->visibility('public'),
                TextInput::make('sort_order')->numeric()->default(0)->label(__('common.sort')),
                Toggle::make('is_active')->default(true)->label(__('resources.product.fields.is_active')),
            ]);
    }
}
