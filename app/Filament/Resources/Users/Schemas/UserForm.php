<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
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
                    ->placeholder('Full Name')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->password()
                    ->required(fn($context) => $context === 'create') // required on create
                    ->dehydrateStateUsing(fn($state) => $state ? bcrypt($state) : null)
                    ->label('Password')
                    ->hint(fn($context) => $context === 'edit' ? 'Leave empty to keep current password' : null)
                    ->nullable(fn($context) => $context === 'edit'),

                Toggle::make('is_active')
                    ->disabled(
                        fn($record) =>
                        Auth::id() === $record?->id
                            || ! Auth::user()?->can('Update:User')
                            || $record?->is_super_admin
                    )
                    ->default(true),

                CheckboxList::make('roles')
                    ->relationship('roles', 'name')
                    ->saveRelationshipsUsing(fn($record, $state) => $record->syncRoles($state))
                    ->searchable(),
            ]);
    }
}
