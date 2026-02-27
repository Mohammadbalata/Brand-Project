<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use App\Services\DamageReportWorkflowService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class EscalateDamageReportAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'escalate damage report';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.escalate'))
            ->visible(
                fn($record): bool =>
                checkPermission('Escalate:DamageReport') &&
                    !in_array($record->status, [DamageReportStatus::APPROVED, DamageReportStatus::REJECTED, DamageReportStatus::ESCALATED])
            )
            ->icon('heroicon-o-shield-exclamation')
            ->color('danger')
            ->requiresConfirmation()
            ->schema([
                Textarea::make('reason')
                    ->label(__('app.escalation_reason'))
                    ->required(),
            ])
            ->action(function (array $data, $record) {
                app(DamageReportWorkflowService::class)->transitionTo(
                    $record,
                    DamageReportStatus::ESCALATED,
                    authPanelUser(),
                    $data['reason']
                );

                Notification::make()
                    ->title(__('app.damage_report_escalated_successfully'))
                    ->warning()
                    ->send();
            });
    }
}
