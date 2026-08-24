<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use App\Traits\ChecksPermissions;
use App\Traits\ResourceTranslation;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    use ChecksPermissions;
    use ResourceTranslation;

    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelopeOpen;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.sales');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            //
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('shop.name'))->searchable(),
                TextColumn::make('email')->label(__('shop.email'))->placeholder('—'),
                TextColumn::make('phone')->label(__('shop.phone'))->placeholder('—'),
                TextColumn::make('subject')->label(__('shop.subject'))->limit(30)->placeholder('—'),
                TextColumn::make('body')->label(__('shop.message'))->limit(60),
                IconColumn::make('is_read')
                    ->label(__('resources.contact_message.fields.is_read'))
                    ->boolean(),
                TextColumn::make('created_at')->dateTime('Y/m/d H:i'),
            ])
            ->recordActions([
                // Read/unread toggle + WhatsApp reply (spec §10)
                Action::make('toggle_read')
                    ->label(__('resources.contact_message.actions.toggle_read'))
                    ->icon('heroicon-o-envelope')
                    ->action(fn (ContactMessage $record) => $record->update(['is_read' => ! $record->is_read])),
                Action::make('reply_whatsapp')
                    ->label(__('resources.contact_message.actions.reply_whatsapp'))
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->visible(fn (ContactMessage $record) => filled($record->phone))
                    ->url(fn (ContactMessage $record) => 'https://wa.me/'.preg_replace('/\D+/', '', $record->phone), shouldOpenInNewTab: true),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactMessages::route('/'),
        ];
    }
}
