<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use App\Models\GisReview;
use Filament\Actions\Action;

class RequestGISReviewAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'request gis review';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.request_gis_review'))
            ->visible(
                fn($record): bool =>
                auth()->user()->hasRole('neighborhood_supervisor')
                    && $record->status == DamageReportStatus::SUBMITTED
            )
            ->icon('heroicon-o-map-pin')
            ->color('info')
            ->requiresConfirmation()
            ->action(function (array $data, $record) {

                GisReview::create([
                    'damage_report_id' => $record->id,
                    // 'requested_by' => Auth::id(),
                    'issue_type' => $data['issue_type'],
                ]);



                // Send success notification
                \Filament\Notifications\Notification::make()
                    ->title(__('app.gis_review_requested_successfully'))
                    ->success()
                    ->send();


                // TODO : 
                // send a database notification to the first available gis_reviewer in the same neighborhood as the damage report 
            })
            ->modalHeading(__('app.gis_review_requested_modal_heading'))
            ->modalSubmitActionLabel(__('app.gis_review_requested_modal_submit_action_label'))
            ->modalWidth('md');
    }
}
