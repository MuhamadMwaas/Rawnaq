<?php

namespace App\Filament\Components;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

/**
 * Language-tab builder for spatie-translatable attributes (spec §11):
 * renders العربية / English tabs that write into {field}.ar and {field}.en,
 * which hydrate/dehydrate through the model's JSON translatable cast.
 *
 * Filament core has no ->translatable() on fields, so every editable
 * translated attribute in the panel goes through this helper.
 */
class Translatable
{
    public static function input(string $field, string $label, bool $required = false, int $maxLength = 255): Tabs
    {
        return self::build(
            $field,
            fn (string $locale): TextInput => TextInput::make("{$field}.{$locale}")
                ->label($label)
                ->maxLength($maxLength),
            $required,
        );
    }

    public static function textarea(string $field, string $label, bool $required = false, int $rows = 3): Tabs
    {
        return self::build(
            $field,
            fn (string $locale): Textarea => Textarea::make("{$field}.{$locale}")
                ->label($label)
                ->rows($rows),
            $required,
        );
    }

    public static function richText(string $field, string $label, bool $required = false): Tabs
    {
        return self::build(
            $field,
            fn (string $locale): RichEditor => RichEditor::make("{$field}.{$locale}")
                ->label($label)
                ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'h2', 'h3', 'undo', 'redo']),
            $required,
        );
    }

    /**
     * @param  callable(string): mixed  $factory
     */
    protected static function build(string $field, callable $factory, bool $required = false): Tabs
    {
        return Tabs::make($field)
            ->tabs([
                // Arabic is the default locale — required lives here only,
                // English stays optional to never block saving (spec ق2).
                Tab::make(__('languages.ar'))
                    ->badge(__('languages.default_badge'))
                    ->schema([
                        $factory('ar')->required($required)->columnSpanFull(),
                    ]),
                Tab::make(__('languages.en'))
                    ->schema([
                        $factory('en')->columnSpanFull(),
                    ]),
            ])
            ->columnSpanFull();
    }
}
