<?php

namespace App\Filament\Resources\DamageReports\Schemas;

use App\Enums\DamageReportStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;


class DamageReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('citizen_id')
                    ->label(strval(__('app.citizen')))
                    ->relationship('citizen', 'full_name')
                    ->getOptionLabelFromRecordUsing(
                        fn($record) => $record->full_name ?? '—'
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('neighborhood_id')
                    ->label(strval(__('app.neighborhood')))
                    ->relationship('neighborhood', 'name')
                    ->getOptionLabelFromRecordUsing(
                        fn($record) => $record->name ?? '—'
                    )
                    ->searchable()
                    ->preload()
                    ->required(),


                TextInput::make('address')
                    ->label(strval(__('app.address')))
                    ->required(),

                TextInput::make('landmark')
                    ->label(strval(__('app.landmark')))
                    ->required(),

                TextInput::make('description')
                    ->label(strval(__('app.description'))),

                Select::make('status')
                    ->label(strval(__('app.status')))
                    ->options(DamageReportStatus::options()),

                TextInput::make('initial_damage_level')
                    ->label(strval(__('app.initial_damage_level')))
                    ->required(),

                // TextInput::make('damage_details')
                //     ->label(strval(__('app.damage_details')))
                //     ->required(),
            ]);
    }
}
