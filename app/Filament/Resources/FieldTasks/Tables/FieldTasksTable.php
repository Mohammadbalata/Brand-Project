<?php

namespace App\Filament\Resources\FieldTasks\Tables;

use App\Enums\DamageReportStatus;
use App\Enums\FieldTaskPriority;
use App\Enums\FieldTaskStatus;
use App\Services\DamageReportWorkflowService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FieldTasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('app.id'))
                    ->sortable(),
                TextColumn::make('damageReport.report_code')
                    ->label(__('app.report_code'))
                    ->searchable()
                    ->copyable(),
                TextColumn::make('fieldTeam.name')
                    ->label(__('app.field_team'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('activatedBy.name')
                    ->label(__('app.activated_by'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('priority')
                    ->label(__('app.priority'))
                    ->badge(),
                TextColumn::make('sla_hours')
                    ->alignCenter()
                    ->label(__('app.sla_hours'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge(),
                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('app.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('app.status'))
                    ->options(FieldTaskStatus::class),
                SelectFilter::make('priority')
                    ->label(__('app.priority'))
                    ->options(FieldTaskPriority::class),
            ])
            ->recordActions([
                Action::make('download_pdf')
                    ->label(__('app.download_pdf'))
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->url(fn($record) => route('field-tasks.download', $record))
                    ->openUrlInNewTab(),

                Action::make('approve')
                    ->label(__('app.approve'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->status === FieldTaskStatus::COMPLETED && checkPermission('Approve:FieldTask'))
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        \Illuminate\Support\Facades\DB::transaction(function () use ($record) {
                            $record->update([
                                'status' => FieldTaskStatus::APPROVED,
                                'approved_by' => authPanelUser()->id,
                                'approved_at' => now(),
                            ]);

                            // Transition the damage report
                            app(DamageReportWorkflowService::class)->transitionTo(
                                $record->damageReport,
                                DamageReportStatus::FIELD_VERIFIED,
                                authPanelUser(),
                                "Field task #{$record->id} approved by supervisor."
                            );
                        });

                        \Filament\Notifications\Notification::make()
                            ->title(__('app.field_task_approved_successfully'))
                            ->success()
                            ->send();
                    }),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}
