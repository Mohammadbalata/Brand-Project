<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Governorate;
use App\Models\Municipality;
use App\Models\Neighborhood;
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
                    ->dehydrated(fn($state) => filled($state))
                    ->hint(fn($context) => $context === 'edit' ? __('app.password_edit_hint') : null),

                Toggle::make('is_active')
                    ->label(__('app.is_active'))
                    ->disabled(
                        fn($record) => Auth::id() === $record?->id ||
                            ! checkPermission('Update:User') ||
                            $record?->is_super_admin
                    )
                    ->default(true),

                Select::make('location_scope')
                    ->label(__('app.location_scope'))
                    ->options([
                        'governorate' => __('app.governorate'),
                        'municipality' => __('app.municipality'),
                        'neighborhood' => __('app.neighborhood'),
                    ])
                    ->placeholder(__('app.select_location_scope'))
                    ->live()
                    ->afterStateHydrated(function (Set $set, $record) {
                        if ($record) {
                            $set('location_scope', $record->location_scope);
                        }
                    })
                    ->afterStateUpdated(function (Set $set, ?string $state) {
                        if ($state !== 'governorate') $set('governorates', []);
                        if ($state !== 'municipality') $set('municipalities', []);
                        if ($state !== 'neighborhood') $set('neighborhoods', []);
                    })
                    ->dehydrated(false),

                Select::make('governorates')
                    ->label(__('app.governorates'))
                    ->multiple()
                    ->relationship('governorates', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn(Get $get) => $get('location_scope') === 'governorate')
                    ->saveRelationshipsUsing(function ($record, $state) {
                        $record->governorates()->sync($state ?? []);
                        $record->municipalities()->detach();
                        $record->neighborhoods()->detach();
                    }),

                Select::make('municipalities')
                    ->label(__('app.municipalities'))
                    ->multiple()
                    ->relationship('municipalities', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn(Get $get) => $get('location_scope') === 'municipality')
                    ->saveRelationshipsUsing(function ($record, $state) {
                        $record->municipalities()->sync($state ?? []);
                        $record->governorates()->detach();
                        $record->neighborhoods()->detach();
                    }),

                Select::make('neighborhoods')
                    ->label(__('app.neighborhoods'))
                    ->multiple()
                    ->relationship('neighborhoods', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn(Get $get) => $get('location_scope') === 'neighborhood')
                    ->saveRelationshipsUsing(function ($record, $state) {
                        $record->neighborhoods()->sync($state ?? []);
                        $record->governorates()->detach();
                        $record->municipalities()->detach();
                    }),

                CheckboxList::make('roles')
                    ->label(__('app.roles'))
                    ->relationship('roles', 'name')
                    ->saveRelationshipsUsing(fn($record, $state) => $record->syncRoles($state))
                    ->searchable(),
            ]);
    }
}
