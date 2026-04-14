<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportProcessStage;
use App\Filament\Resources\DamageReports\DamageReportResource;
use App\Services\AuditService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Auth;

class MoveDamageReportToNextStageAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'move damage report to next stage';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.move_damage_report_to_next_stage'))
            ->visible(fn($record) => $this->shouldShowAction($record))
            ->icon('heroicon-o-arrow-right')
            ->color('primary')
            ->requiresConfirmation()
            ->schema([
                Textarea::make('notes')
                    ->label(__('app.notes'))
                    ->required()
                    ->maxLength(500),
            ])
            ->action(function (array $data, $record) {
                $this->handle($data, $record);
            })

            ->modalHeading(__('app.move_damage_report_to_next_stage_modal_heading'))
            ->modalWidth('md');
    }



    public function handle(array $data, $record)
    {
        $currentStage = $record->report_process_stage;

        $nextStage = $currentStage?->next();

        if (!$nextStage) {
            \Filament\Notifications\Notification::make()
                ->title(__('app.already_in_final_stage'))
                ->danger()
                ->send();

            return;
        }

        AuditService::logMoveDamageReportToNextStage(
            subject: $record,
            oldStage: $currentStage->value,
            newStage: $nextStage->value,
            reason: $data['notes'],
        );

        $record->report_process_stage = $nextStage;

        $record->status = $nextStage->toStatus();

        $record->save();

        \Filament\Notifications\Notification::make()
            ->title(__('app.damage_report_moved_to_next_stage'))
            ->body($nextStage->getLabel())
            ->success()
            ->send();


        return redirect(DamageReportResource::getUrl('index'));
    }


    public function shouldShowAction($record): bool
    {
        if (! $record) {
            return false;
        }

        $admin = authPanelUser();

        $reviews = $record->reviews()
            ->where('reviewed_by', Auth::id())
            ->get();

        if ($reviews->count() < 2) {
            return false;
        }

        foreach ($admin->getRoleNames() as $role) {
            if ($record->report_process_stage === DamageReportProcessStage::fromRole($role)) {
                return true;
            }
        }

        return false;
    }
}
