<?php

namespace App\Filament\Resources\Complaints\Tables;

use App\Enums\ComplaintStatus;
use App\Enums\ComplaintType;
use App\Enums\ResolutionType;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ComplaintsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('app.id'))
                    ->sortable(),

                TextColumn::make('code')
                    ->label(__('app.complaint_code'))
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label(__('app.complaint_type'))
                    ->badge()
                    ->sortable(),

                TextColumn::make('citizen.full_name')
                    ->label(__('app.citizen'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('damageReport.report_code')
                    ->label(__('app.damage_report'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('description')
                    ->label(__('app.complaint_description'))
                    ->limit(40)
                    ->tooltip(fn($record) => $record->description)
                    ->toggleable(),

                TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge()
                    ->sortable(),

                TextColumn::make('current_level')
                    ->label(__('app.complaint_current_level'))
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('assignedTo.name')
                    ->label(__('app.complaint_assigned_to'))
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('resolution_type')
                    ->label(__('app.complaint_resolution_type'))
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('respondedBy.name')
                    ->label(__('app.complaint_responded_by'))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sla_deadline')
                    ->label(__('app.complaint_sla_deadline'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TrashedFilter::make(),

                SelectFilter::make('type')
                    ->label(__('app.complaint_type'))
                    ->options(ComplaintType::options())
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label(__('app.status'))
                    ->options(ComplaintStatus::options())
                    ->searchable()
                    ->preload(),

                SelectFilter::make('resolution_type')
                    ->label(__('app.complaint_resolution_type'))
                    ->options(ResolutionType::options())
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
