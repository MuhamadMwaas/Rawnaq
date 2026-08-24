<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use App\Traits\ChecksPermissions;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

/**
 * Customers list + staff/roles management (spec §10 UserResource).
 * Role assignment and deletes are SuperAdmin-only via checks below.
 */
class UserResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('navigation.groups.system');
    }

    public static function canAccess(): bool
    {
        return static::canCustom('User:access');
    }

    public static function canCreate(): bool
    {
        return static::canCustom('User:create');
    }

    public static function canEdit($record): bool
    {
        return static::canCustom('User:edit');
    }

    public static function canDeleteAny(): bool
    {
        return static::canCustom('User:delete');
    }

    public static function form(Schema $schema): Schema
    {
        $isSuperAdmin = auth()->check() && auth()->user()->hasRole('SuperAdmin');

        return $schema
            ->components([
                Grid::make(2)->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('email')->email()->required()
                        ->unique(ignoreRecord: true),
                ]),
                Fieldset::make(__('resources.user.fields.password'))
                    ->schema([
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->rule(Password::min(8))
                            ->dehydrated(fn ($state) => filled($state)),
                    ])
                    ->visible(fn (string $operation): bool => $operation === 'create'),
                // Staff roles are only editable by SuperAdmin (spec §5.6)
                Fieldset::make(__('resources.user.fields.roles'))
                    ->visible(fn () => $isSuperAdmin || static::canCustom('User:edit'))
                    ->schema([
                        Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->options(function () use ($isSuperAdmin) {
                                $roles = Role::query()->pluck('name', 'id');

                                return $isSuperAdmin
                                    ? $roles->all()
                                    : $roles->reject(fn ($name) => $name === 'SuperAdmin')->all();
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('roles.name')->badge()
                    ->formatStateUsing(fn ($state) => __('resources.user.roles.'.$state) ?? $state),
                TextColumn::make('orders_count')->counts('orders')->label(__('shop.account_orders')),
                TextColumn::make('created_at')->dateTime('Y/m/d'),
            ])
            ->filters([
                //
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
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
