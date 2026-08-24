<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Components\Translatable;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('department_id')
                    ->label(__('resources.department.label'))
                    ->relationship('department', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale(), false))
                    ->required()
                    ->live(),
                Select::make('parent_id')
                    ->label(__('resources.category.fields.parent'))
                    // Parent options are filtered to the chosen department (spec §10)
                    ->options(function (callable $get) {
                        if (! $get('department_id')) {
                            return [];
                        }

                        return Category::query()
                            ->where('department_id', $get('department_id'))
                            ->whereNull('parent_id')
                            ->when($get('id'), fn ($q, $id) => $q->whereKeyNot($id))
                            ->orderBy('sort_order')
                            ->get()
                            ->mapWithKeys(fn ($c) => [$c->id => $c->getTranslation('name', app()->getLocale(), false)])
                            ->all();
                    })
                    ->searchable()
                    ->helperText(__('resources.category.parent_hint')),
                Grid::make(2)->schema([
                    TextInput::make('code')
                        ->label(__('resources.category.fields.code'))
                        ->length(2)
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->helperText(__('resources.category.code_hint')),
                    TextInput::make('slug')->unique(ignoreRecord: true),
                ]),
                Translatable::input('name', __('resources.product.fields.name'), required: true),
                Translatable::textarea('description', __('resources.product.fields.description'), rows: 4),
                Grid::make(2)->schema([
                    Translatable::input('meta_title', __('resources.product.fields.meta_title')),
                    TextInput::make('sort_order')->numeric()->default(0)->label(__('common.sort')),
                ]),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')->directory('img/categories')->visibility('public'),
                Toggle::make('is_active')->label(__('resources.product.fields.is_active'))->default(true),
                Fieldset::make(__('resources.product.tabs.publishing'))->schema([
                    Translatable::textarea('meta_description', __('resources.product.fields.meta_description'), rows: 2),
                ]),
            ]);
    }
}
