<?php

namespace App\Filament\Resources\Neighborhoods\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NeighborhoodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('app.neighborhood_name')) 
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('name_en')
                    ->label(__('app.neighborhood_name_en')) 
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('latitude')
                    ->label(__('app.latitude'))
                    ->numeric()
                    ->required()
                    ->step(0.000001),

                TextInput::make('longitude')
                    ->label(__('app.longitude'))
                    ->numeric()
                    ->required()
                    ->step(0.000001),

            ]);
    }
}
