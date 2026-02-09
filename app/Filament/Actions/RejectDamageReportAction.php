<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;

class RejectDamageReportAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'reject damage report';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.reject'))
            ->visible(fn($record): bool =>
            auth()->user()->hasRole('neighborhood_supervisor')
                && $record->status == DamageReportStatus::SUBMITTED)
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->requiresConfirmation()
            ->schema([
                Textarea::make('reject_reason')
                    ->label(__('app.reject_reason'))
                    ->required()
                    ->maxLength(500),
            ])
            ->action(function (array $data, $record) {
                $record->update([
                    'status' => DamageReportStatus::REJECTED,
                    'reject_reason' => $data['reject_reason'],
                ]);

                // activity()
                //     ->causedBy(auth()->user())
                //     ->performedOn($record)
                //     ->withProperties([
                //         'status' => DamageReportStatus::REJECTED,
                //     ])
                //     ->log('reject damage report');

                // Send success notification
                \Filament\Notifications\Notification::make()
                    ->title(__('app.damage_report_rejected_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.reject_damage_report_modal_heading'))
            ->modalSubmitActionLabel(__('app.reject_damage_report_modal_submit_action_label'))
            ->modalWidth('md');
    }
}
