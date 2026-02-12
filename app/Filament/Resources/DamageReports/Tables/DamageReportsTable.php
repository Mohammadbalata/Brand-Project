<?php

namespace App\Filament\Resources\DamageReports\Tables;

use App\Enums\DamageReportStatus;
use App\Filament\Actions\ActivateFieldTaskAction;
use App\Filament\Actions\RejectDamageReportAction;
use App\Filament\Actions\RequestGISReviewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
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
                    ->searchable()
                    ->copyable(),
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
                    ->badge(),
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
                // Filter::make('status')->schema([
                //     Select::make('status')
                //     ->options(DamageReportStatus::options())
                // ])
            ])
            ->recordActions([
                ActionGroup::make([
                    // EditAction::make(),
                    ActivateFieldTaskAction::make(),
                    RejectDamageReportAction::make(),
                    RequestGISReviewAction::make(),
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
