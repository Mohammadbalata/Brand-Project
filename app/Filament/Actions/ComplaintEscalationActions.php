<?php

namespace App\Filament\Actions;

use App\Models\User;
use App\Services\ComplaintResponseService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class ComplaintEscalationActions
{
    /**
     * Supervisor escalates the complaint to a higher level.
     */
    public static function escalate(): Action
    {
        return Action::make('escalate')
            ->label(__('app.complaint_action_escalate'))
            ->icon('heroicon-o-arrow-up-circle')
            ->color('warning')
            ->modalHeading(__('app.complaint_action_escalate'))
            ->modalWidth('lg')
            ->schema([
                Select::make('escalated_to')
                    ->label(__('app.complaint_escalate_to'))
                    ->options(function () {
                        return User::role('general_supervisor')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->nullable()
                    ->helperText(__('app.complaint_escalate_to_helper'))
                    ->native(false),

                Textarea::make('escalation_reason')
                    ->label(__('app.complaint_escalation_reason'))
                    ->required()
                    ->rows(4)
                    ->maxLength(2000)
                    ->placeholder(__('app.complaint_escalation_reason_placeholder')),
            ])
            ->visible(fn($record) => ($record->isPending() || $record->isInProgress()) && checkPermission('Escalate:Complaint'))
            ->action(function ($record, array $data) {
                try {
                    app(ComplaintResponseService::class)->escalate(
                        complaint: $record,
                        reason: $data['escalation_reason'],
                        escalateToUserId: $data['escalated_to'] ?? null,
                    );

                    Notification::make()
                        ->title(__('app.complaint_escalated_successfully'))
                        ->success()
                        ->send();
                } catch (\Exception $e) {
                    Notification::make()
                        ->title(__('app.error'))
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    /**
     * General supervisor reopens a resolved/rejected/closed complaint.
     */
    public static function reopen(): Action
    {
        return Action::make('reopen')
            ->label(__('app.complaint_action_reopen'))
            ->icon('heroicon-o-arrow-path')
            ->color('warning')
            ->modalHeading(__('app.complaint_action_reopen'))
            ->modalWidth('md')
            ->schema([
                Textarea::make('reason')
                    ->label(__('app.complaint_reopen_reason'))
                    ->required()
                    ->rows(4)
                    ->maxLength(2000)
                    ->placeholder(__('app.complaint_reopen_reason_placeholder')),
            ])
            ->visible(fn($record) => ($record->isResolved() || $record->isRejected() || $record->isClosed()) && checkPermission('Reopen:Complaint'))
            ->action(function ($record, array $data) {
                try {
                    app(ComplaintResponseService::class)->reopen($record, $data['reason']);

                    Notification::make()
                        ->title(__('app.complaint_reopened_successfully'))
                        ->success()
                        ->send();
                } catch (\Exception $e) {
                    Notification::make()
                        ->title(__('app.error'))
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }
}
