<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use App\Enums\RecommendationTypes;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;

class RecommendPreapprovalAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'recommend preapproval';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.preapproval_recommendation'))
            ->visible(fn($record): bool =>
            checkPermission('AddPreapproval:Recommendation')
                && ($record->status == DamageReportStatus::SUBMITTED || $record->status == DamageReportStatus::NEED_COMPLETION)
                && !$record->recommendations()->where('user_id', authPanelUser()->id)->where('type', RecommendationTypes::PREAPPROVAL->value)->exists())
            ->icon('heroicon-o-check-circle')
            ->color('success')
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
                    \App\Enums\RecommendationTypes::PREAPPROVAL,
                    $data['notes']
                );

                // Send success notification
                \Filament\Notifications\Notification::make()
                    ->title(__('app.recommend_damage_report_preapproval_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.recommend_damage_report_preapproval_modal_heading'))
            ->modalWidth('md');
    }
}
