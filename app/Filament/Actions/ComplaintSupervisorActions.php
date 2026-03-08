<?php

namespace App\Filament\Actions;

use App\Enums\ResolutionType;
use App\Services\ComplaintResponseService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class ComplaintSupervisorActions
{
    /**
     * Supervisor takes ownership of a pending complaint.
     */
    public static function takeOwnership(): Action
    {
        return Action::make('takeOwnership')
            ->label(__('app.complaint_action_take_ownership'))
            ->icon('heroicon-o-hand-raised')
            ->color('info')
            ->requiresConfirmation()
            ->modalHeading(__('app.complaint_action_take_ownership'))
            ->modalDescription(__('app.complaint_action_take_ownership_confirmation'))
            ->modalSubmitActionLabel(__('app.confirm'))
            ->visible(fn($record) => $record->isPending() && checkPermission('Respond:Complaint'))
            ->action(function ($record) {
                try {
                    app(ComplaintResponseService::class)->takeOwnership($record);

                    Notification::make()
                        ->title(__('app.complaint_ownership_taken'))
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
     * Supervisor responds to and resolves the complaint.
     */
    public static function respond(): Action
    {
        return Action::make('respond')
            ->label(__('app.complaint_action_respond'))
            ->icon('heroicon-o-chat-bubble-left-right')
            ->color('success')
            ->modalHeading(__('app.complaint_action_respond'))
            ->modalWidth('lg')
            ->schema([
                Select::make('resolution_type')
                    ->label(__('app.complaint_resolution_type'))
                    ->options(ResolutionType::options())
                    ->required()
                    ->native(false),

                Textarea::make('response')
                    ->label(__('app.complaint_response'))
                    ->required()
                    ->rows(4)
                    ->maxLength(2000)
                    ->placeholder(__('app.complaint_response_placeholder')),

                Textarea::make('internal_notes')
                    ->label(__('app.complaint_internal_notes'))
                    ->rows(3)
                    ->maxLength(1000)
                    ->placeholder(__('app.complaint_internal_notes_placeholder'))
                    ->helperText(__('app.complaint_internal_notes_helper')),
            ])
            ->visible(fn($record) => ($record->isInProgress() || $record->isEscalated()) && checkPermission('Respond:Complaint'))
            ->action(function ($record, array $data) {
                try {
                    app(ComplaintResponseService::class)->respond(
                        complaint: $record,
                        response: $data['response'],
                        resolutionType: ResolutionType::from($data['resolution_type']),
                        internalNotes: $data['internal_notes'] ?? null,
                    );

                    Notification::make()
                        ->title(__('app.complaint_responded_successfully'))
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
     * Supervisor rejects the complaint with justification.
     */
    public static function reject(): Action
    {
        return Action::make('reject')
            ->label(__('app.complaint_action_reject'))
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->modalHeading(__('app.complaint_action_reject'))
            ->modalWidth('lg')
            ->schema([
                Textarea::make('reason')
                    ->label(__('app.complaint_rejection_reason'))
                    ->required()
                    ->rows(4)
                    ->maxLength(2000)
                    ->placeholder(__('app.complaint_rejection_reason_placeholder')),

                Textarea::make('internal_notes')
                    ->label(__('app.complaint_internal_notes'))
                    ->rows(3)
                    ->maxLength(1000)
                    ->placeholder(__('app.complaint_internal_notes_placeholder'))
                    ->helperText(__('app.complaint_internal_notes_helper')),
            ])
            ->visible(fn($record) => ($record->isInProgress() || $record->isEscalated()) && checkPermission('Reject:Complaint'))
            ->action(function ($record, array $data) {
                try {
                    app(ComplaintResponseService::class)->reject(
                        complaint: $record,
                        reason: $data['reason'],
                        internalNotes: $data['internal_notes'] ?? null,
                    );

                    Notification::make()
                        ->title(__('app.complaint_rejected_successfully'))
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
     * Add an internal note to the complaint (supervisor-only).
     */
    public static function addInternalNote(): Action
    {
        return Action::make('addInternalNote')
            ->label(__('app.complaint_action_add_note'))
            ->icon('heroicon-o-pencil-square')
            ->color('gray')
            ->modalHeading(__('app.complaint_action_add_note'))
            ->modalWidth('md')
            ->schema([
                Textarea::make('note')
                    ->label(__('app.complaint_internal_note'))
                    ->required()
                    ->rows(4)
                    ->maxLength(1000)
                    ->placeholder(__('app.complaint_internal_note_placeholder')),
            ])
            ->visible(fn($record) => $record->isOpen() && checkPermission('Respond:Complaint'))
            ->action(function ($record, array $data) {
                try {
                    app(ComplaintResponseService::class)->addInternalNote($record, $data['note']);

                    Notification::make()
                        ->title(__('app.complaint_note_added'))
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
