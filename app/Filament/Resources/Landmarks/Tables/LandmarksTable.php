<?php

namespace App\Filament\Resources\Landmarks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LandmarksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('app.id'))
                    ->sortable(),

                TextColumn::make('name')
                    ->label(__('app.landmark_name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('neighborhood.name')
                    ->label(__('app.neighborhood'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('neighborhood.municipality.name')
                    ->label(__('app.municipality'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('neighborhood.municipality.governorate.name')
                    ->label(__('app.governorate'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('latitude')
                    ->label(__('app.latitude')),

                TextColumn::make('longitude')
                    ->label(__('app.longitude')),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}
