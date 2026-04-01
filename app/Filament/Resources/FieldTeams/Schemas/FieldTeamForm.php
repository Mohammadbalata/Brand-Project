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
                    ->label(__('app.name'))
                    ->required(),
                
                Toggle::make('is_active')
                    ->label(__('app.is_active'))
                    ->default(true)
                    ->required(),
            ]);
    }
}
