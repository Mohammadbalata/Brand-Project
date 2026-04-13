<?php

namespace App\Filament\Resources\DamageReports\Tables;

use App\Enums\DamageReportProcessStage;
use App\Enums\DamageReportStatus;
use App\Filament\Exports\DamageReportExporter;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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
                TextColumn::make('landmark.name')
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
                SelectFilter::make('status')
                    ->label(__('app.status'))
                    ->options(DamageReportStatus::options())
                    ->searchable()
                    ->preload(),
                SelectFilter::make('report_process_stage')
                    ->label(__('app.report_process_stage'))
                    ->options(DamageReportProcessStage::options())
                    ->searchable()
                    ->preload(),
                SelectFilter::make('postal_code')
                    ->visible(checkPermission('AddPostalCode:DamageReport'))
                    ->label(__('app.postal_code'))
                    ->schema([
                        TextInput::make('postal_code')
                            ->label(__('app.postal_code')),
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['postal_code']) {
                            $query->where('postal_code', $data['postal_code']);
                        }
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    ExportAction::make()
                        ->label(__('app.export_damage_report'))
                        ->visible(checkPermission('Export:DamageReport'))
                        ->modifyQueryUsing(fn(Builder $query, $record) => $query->where('id', $record->id))
                        ->exporter(DamageReportExporter::class),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->visible(checkPermission('Export:DamageReport'))
                        ->maxRows(20)
                        ->exporter(DamageReportExporter::class),
                    // DeleteBulkAction::make(),
                    // ForceDeleteBulkAction::make(),
                    // RestoreBulkAction::make(),
                ]),
            ]);
    }
}
