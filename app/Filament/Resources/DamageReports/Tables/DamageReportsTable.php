<?php

namespace App\Filament\Resources\DamageReports\Tables;

use App\Enums\DamageReportStatus;
use App\Filament\Actions\ActivateFieldTaskAction;
use Filament\Actions\ActionGroup;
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
                TextColumn::make('landmark')
                    ->label(__('app.landmark'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge()
                    ->sortable(),
                TextColumn::make('initial_damage_level')
                    ->label(__('app.initial_damage_level'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    // EditAction::make(),
                    ActivateFieldTaskAction::make()->visible(auth()->user()->can('Create:FieldTask')),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                    // ForceDeleteBulkAction::make(),
                    // RestoreBulkAction::make(),
                ]),
            ]);
    }
}
