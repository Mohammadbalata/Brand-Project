<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use App\Services\DamageReportWorkflowService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class ApproveDamageReportAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'approve damage report';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.approve'))
            ->visible(
                fn($record): bool =>
                checkPermission('Approve:DamageReport') &&
                    in_array($record->status, [DamageReportStatus::PRE_APPROVED, DamageReportStatus::FIELD_VERIFIED])
            )
            ->icon('heroicon-o-check-badge')
            ->color('success')
            ->requiresConfirmation()
            ->schema([
                Textarea::make('comment')
                    ->label(__('app.approval_comment'))
                    ->placeholder(__('app.optional_comment')),
            ])
            ->action(function (array $data, $record) {
                app(DamageReportWorkflowService::class)->transitionTo(
                    $record,
                    DamageReportStatus::APPROVED,
                    authPanelUser(),
                    $data['comment'] ?? 'Final approval granted.'
                );

                Notification::make()
                    ->title(__('app.damage_report_approved_successfully'))
                    ->success()
                    ->send();
            });
    }
}
