<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use App\Enums\RecommendationTypes;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;

class ChangeStatusToNeedCompletionAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'change status to need completion';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.change_to_need_completion'))
            ->visible(fn($record): bool =>
            auth()->user()->can('ChangeStatus:DamageReport')
                && $record->status == DamageReportStatus::SUBMITTED)
            ->icon('heroicon-o-exclamation-circle')
            ->color('warning')
            ->requiresConfirmation()
            ->schema([
                Textarea::make('notes')
                    ->label(__('app.notes'))
                    ->required()
                    ->maxLength(500),
            ])
            ->action(function (array $data, $record) {
                $record->notes()->create([
                    'user_id' => auth()->id(),
                    'note' => $data['notes'],
                ]);

                $record->update([
                    'status' => DamageReportStatus::NEED_COMPLETION->value
                ]);

                // activity()
                //     ->causedBy(auth()->user())
                //     ->performedOn($record)
                //     ->withProperties([
                //         'status' => DamageReportStatus::PREAPPROVED,
                //     ])
                //     ->log('preapprove damage report');

                // Send success notification
                \Filament\Notifications\Notification::make()
                    ->title(__('app.change_status_to_need_completion_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.change_status_to_need_completion_modal_heading'))
            ->modalWidth('md');
    }
}
