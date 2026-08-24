<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label(__('resources.order.fields.number'))
                    ->searchable()->sortable()->badge()->copyable(),
                TextColumn::make('customer_name')->label(__('shop.full_name'))->searchable(),
                TextColumn::make('customer_phone')->label(__('shop.phone_number'))->searchable(),
                TextColumn::make('customer_city')->label(__('shop.city')),
                TextColumn::make('items_count')->counts('items')->label(__('shop.items_count', ['count' => ''])),
                TextColumn::make('grand_total')
                    ->label(__('shop.total'))
                    ->money(fn () => Setting::get('currency', 'SYP'), 0)
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('shop.order_status'))
                    ->badge()
                    ->formatStateUsing(fn (OrderStatus $state) => $state->getLabel())
                    ->sortable(),
                TextColumn::make('created_at')->label(__('shop.order_date'))->dateTime('Y/m/d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('shop.order_status'))
                    ->options(collect(OrderStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->getLabel()])),
                Filter::make('created_at')
                    ->label(__('shop.order_date'))
                    ->schema([
                        DatePicker::make('from')->label(__('resources.order.fields.from')),
                        DatePicker::make('until')->label(__('resources.order.fields.until')),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when($data['from'] ?? null, fn ($q) => $q->whereDate('created_at', '>=', $data['from']))
                            ->when($data['until'] ?? null, fn ($q) => $q->whereDate('created_at', '<=', $data['until']));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                ActionGroup::make([
                    // State machine actions (spec §5.3/§10)
                    Action::make('confirm')
                        ->label(__('resources.order.actions.confirm'))
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->visible(fn ($record) => $record->status === OrderStatus::Pending)
                        ->requiresConfirmation()
                        ->action(fn ($record) => $record->markConfirmed()),
                    Action::make('ship')
                        ->label(__('resources.order.actions.ship'))
                        ->icon('heroicon-o-truck')
                        ->color('primary')
                        ->visible(fn ($record) => $record->status === OrderStatus::Confirmed)
                        ->requiresConfirmation()
                        ->action(fn ($record) => $record->markShipped()),
                    Action::make('deliver')
                        ->label(__('resources.order.actions.deliver'))
                        ->icon('heroicon-o-home')
                        ->color('success')
                        ->visible(fn ($record) => in_array($record->status, [OrderStatus::Confirmed, OrderStatus::Shipped], true))
                        ->requiresConfirmation()
                        ->action(fn ($record) => $record->markDelivered()),
                    Action::make('cancel')
                        ->label(__('resources.order.actions.cancel'))
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn ($record) => $record->status !== OrderStatus::Cancelled && $record->status !== OrderStatus::Delivered)
                        ->schema([
                            Textarea::make('cancel_reason')
                                ->label(__('resources.order.fields.cancel_reason'))
                                ->required(),
                        ])
                        ->action(fn ($record, array $data) => $record->markCancelled($data['cancel_reason'])),
                    Action::make('reopen_whatsapp')
                        ->label(__('resources.order.actions.reopen_whatsapp'))
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('success')
                        ->url(fn ($record) => $record->whatsappUrl(), shouldOpenInNewTab: true),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
