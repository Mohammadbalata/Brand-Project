<?php

namespace App\Filament\Resources\DamageReports\Tables;

use App\Enums\DamageReportStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DamageReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('app.id'))
                    ->sortable(),
                TextColumn::make('report_code')
                    ->label(__('app.report_code'))
                    ->searchable(),
                TextColumn::make('citizen.full_name')
                    ->label(__('app.citizen'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('neighborhood.name')
                    ->label(__('app.neighborhood'))
                    ->searchable()
                    ->sortable(),
                // TextColumn::make('latitude')
                //     ->label(__('app.latitude'))
                //     ->searchable()
                //     ->sortable(),
                // TextColumn::make('longitude')
                //     ->label(__('app.longitude'))
                //     ->searchable()
                //     ->sortable(),
                // TextColumn::make('address')
                //     ->label(__('app.address'))
                //     ->searchable()
                //     ->sortable(),
                TextColumn::make('landmark')
                    ->label(__('app.landmark'))
                    ->searchable()
                    ->sortable(),
                // TextColumn::make('description')
                //     ->label(__('app.description'))
                //     ->searchable()
                //     ->sortable(),
                TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge()
                    ->sortable(),
                TextColumn::make('initial_damage_level')
                    ->label(__('app.initial_damage_level'))
                    ->searchable()
                    ->sortable(),
                // TextColumn::make('damage_details')
                //     ->label(__('app.damage_details'))
                //     ->searchable()
                //     ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->searchable()
                    ->sortable(),
                // TextColumn::make('updated_at')
                //     ->label(__('app.updated_at'))
                //     ->searchable()
                //     ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
