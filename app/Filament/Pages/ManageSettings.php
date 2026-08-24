<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Traits\ChecksPermissions;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

/**
 * Store settings page (spec §10): store identity, WhatsApp number,
 * currency, social links, default SEO, shipping note, working hours.
 */
class ManageSettings extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.system');
    }

    protected string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return ChecksPermissions::canCustom('Setting:access');
    }

    public static function getNavigationLabel(): string
    {
        return __('settings.title');
    }

    public function getTitle(): string
    {
        return __('settings.title');
    }

    public function mount(): void
    {
        $this->form->fill(Setting::allCached());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('settings.store_identity'))->schema([
                    Grid::make(2)->schema([
                        TextInput::make('store_name_ar')->label(__('settings.store_name_ar')),
                        TextInput::make('store_name_en')->label(__('settings.store_name_en')),
                    ]),
                    FileUpload::make('logo')
                        ->image()->disk('public')->directory('img')->visibility('public')
                        ->label(__('resources.file.label')),
                ]),
                Fieldset::make(__('settings.whatsapp_currency'))->schema([
                    Grid::make(3)->schema([
                        TextInput::make('whatsapp_number')
                            ->label(__('settings.whatsapp_number'))
                            // digits only + country code, no plus (spec §8)
                            ->regex('/^\d{10,15}$/')
                            ->helperText(__('settings.whatsapp_hint')),
                        TextInput::make('currency')->length(3)->default('SYP'),
                        TextInput::make('low_stock_threshold')->numeric()->default(3)
                            ->label(__('settings.low_stock_threshold')),
                    ]),
                    Grid::make(2)->schema([
                        TextInput::make('currency_label_ar')->default('ل.س'),
                        TextInput::make('currency_label_en')->default('SYP'),
                    ]),
                ]),
                Fieldset::make(__('settings.contact'))->schema([
                    Grid::make(3)->schema([
                        TextInput::make('contact_phone'),
                        TextInput::make('contact_email')->email(),
                        TextInput::make('working_hours_ar')->label(__('settings.working_hours_ar')),
                    ]),
                    Grid::make(3)->schema([
                        TextInput::make('working_hours_en')->label(__('settings.working_hours_en')),
                        TextInput::make('address_ar')->label(__('settings.address_ar')),
                        TextInput::make('address_en')->label(__('settings.address_en')),
                    ]),
                ]),
                Fieldset::make(__('settings.social'))->schema([
                    Grid::make(3)->schema([
                        TextInput::make('instagram_url')->url(),
                        TextInput::make('facebook_url')->url(),
                        TextInput::make('tiktok_url')->url(),
                    ]),
                ]),
                Fieldset::make(__('resources.product.tabs.publishing'))->schema([
                    TextInput::make('seo_title_ar')->label(__('settings.seo_title_ar'))->columnSpanFull(),
                    Textarea::make('seo_description_ar')->rows(2)->label(__('settings.seo_desc_ar')),
                    TextInput::make('seo_title_en')->label(__('settings.seo_title_en'))->columnSpanFull(),
                    Textarea::make('seo_description_en')->rows(2)->label(__('settings.seo_desc_en')),
                    Textarea::make('shipping_note_ar')->rows(2)->label(__('settings.shipping_note_ar')),
                    Textarea::make('shipping_note_en')->rows(2)->label(__('settings.shipping_note_en')),
                ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (Setting::defaults() as $key => $_) {
            if (array_key_exists($key, $data) && ! is_array($data[$key])) {
                Setting::set($key, (string) ($data[$key] ?? ''));
            }
        }

        Notification::make()
            ->title(__('settings.saved'))
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')->label(__('common.save'))->submit('save'),
        ];
    }
}
