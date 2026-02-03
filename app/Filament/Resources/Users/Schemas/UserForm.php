<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)
            ->components([
                TextInput::make('name')
                    ->label(__('app.name'))
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->label(__('app.email'))
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->password()
                    ->label(__('app.password'))
                    ->required(fn($context) => $context === 'create')
                    ->dehydrateStateUsing(fn($state) => $state ? bcrypt($state) : null)
                    ->hint(fn($context) => $context === 'edit' ? __('app.password_edit_hint') : null)
                    ->nullable(fn($context) => $context === 'edit'),

                Toggle::make('is_active')
                    ->label(__('app.is_active'))
                    ->disabled(
                        fn($record) => Auth::id() === $record?->id ||
                            ! Auth::user()?->can('Update:User') ||
                            $record?->is_super_admin
                    )
                    ->default(true),

                Select::make('neighborhood_id')
                    ->label(__('app.neighborhood'))
                    ->relationship('neighborhood', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                CheckboxList::make('roles')
                    ->label(__('app.roles'))
                    ->relationship('roles', 'name')
                    ->saveRelationshipsUsing(fn($record, $state) => $record->syncRoles($state))
                    ->searchable(),
            ]);
    }
}
