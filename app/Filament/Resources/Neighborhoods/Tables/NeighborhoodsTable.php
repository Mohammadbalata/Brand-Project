<?php

namespace App\Filament\Resources\Neighborhoods\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NeighborhoodsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('app.id'))
                    ->sortable(),

                TextColumn::make('name')
                    ->label(__('app.neighborhood_name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_en')
                    ->label(__('app.neighborhood_name_en'))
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
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
