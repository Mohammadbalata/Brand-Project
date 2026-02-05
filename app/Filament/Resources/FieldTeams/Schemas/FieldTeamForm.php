<?php

namespace App\Filament\Resources\FieldTeams\Schemas;

use App\Models\Neighborhood;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FieldTeamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
                Select::make('neighborhood_id')
                    ->label(__('app.neighborhood'))
                    ->options(Neighborhood::all()->pluck('name', 'id'))
                    ->required(),
            ]);
    }
}
