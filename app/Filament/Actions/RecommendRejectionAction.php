<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use App\Enums\RecommendationTypes;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;

class RecommendRejectionAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'recommend rejection';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.rejection_recommendation'))
            ->visible(fn($record): bool =>
            checkPermission('AddRejection:Recommendation')
                && $record->status == DamageReportStatus::SUBMITTED
                && !$record->recommendations()->where('user_id', authPanelUser()->id)
                    ->exists())
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->requiresConfirmation()
            ->schema([
                Textarea::make('notes')
                    ->label(__('app.notes'))
                    ->required()
                    ->maxLength(500),
            ])
            ->action(function (array $data, $record) {
                app(\App\Services\RecommendationService::class)->createRecommendation(
                    $record,
                    authPanelUser(),
                    \App\Enums\RecommendationTypes::REJECTION,
                    $data['notes']
                );

                // Send success notification
                \Filament\Notifications\Notification::make()
                    ->title(__('app.recommend_damage_report_rejection_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.recommend_damage_report_rejection_modal_heading'))
            ->modalWidth('md');
    }
}
