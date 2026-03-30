<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Neighborhood;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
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
                    ->dehydrated(fn($state) => filled($state)) // 🔥 الحل هنا
                    ->hint(fn($context) => $context === 'edit' ? __('app.password_edit_hint') : null),

                Toggle::make('is_active')
                    ->label(__('app.is_active'))
                    ->disabled(
                        fn($record) => Auth::id() === $record?->id ||
                            ! Auth::user()?->can('Update:User') ||
                            $record?->is_super_admin
                    )
                    ->default(true),

                Select::make('neighborhoods')
                    ->label(__('app.neighborhoods'))
                    ->multiple()
                    ->relationship('neighborhoods', 'name')
                    ->searchable()
                    ->preload(false)
                    ->suffixAction(
                        Action::make('toggle_select_all')
                            ->icon('heroicon-o-check')
                            ->label(
                                fn(Get $get) =>
                                count($get('neighborhoods') ?? []) === Neighborhood::count()
                                    ? 'Deselect All'
                                    : 'Select All'
                            )
                            ->action(function (Get $get, Set $set) {

                                $allIds = Neighborhood::pluck('id')->toArray();
                                $current = $get('neighborhoods') ?? [];

                                // If all selected → clear
                                if (count($current) === count($allIds)) {
                                    $set('neighborhoods', []);
                                    return;
                                }

                                // Otherwise select all
                                $set('neighborhoods', $allIds);
                            })
                    ),

                CheckboxList::make('roles')
                    ->label(__('app.roles'))
                    ->relationship('roles', 'name')
                    ->saveRelationshipsUsing(fn($record, $state) => $record->syncRoles($state))
                    ->searchable(),
            ]);
    }
}
