<?php

namespace App\Filament\Actions;

use App\Enums\DamageReportStatus;
use App\Enums\RecommendationTypes;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;

class RecommendFeildTaskActivationAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'recommend field task activation';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.field_task_activation_recommendation'))
            ->visible(fn($record): bool =>
            auth()->user()->can('Create:Recommendation')
                && $record->status == DamageReportStatus::SUBMITTED
                && !$record->recommendations()->where('user_id', auth()->id())->where('type', RecommendationTypes::ACTIVATE_FIELD_TASK->value)->exists())
            ->icon('heroicon-o-check-circle')
            ->color('secondary')
            ->requiresConfirmation()
            ->schema([
                Textarea::make('notes')
                    ->label(__('app.notes'))
                    ->required()
                    ->maxLength(500),
            ])
            ->action(function (array $data, $record) {
                $record->recommendations()->create([
                    'user_id' => auth()->id(),
                    'notes' => $data['notes'],
                    'type' => RecommendationTypes::ACTIVATE_FIELD_TASK->value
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
                    ->title(__('app.recommend_damage_report_field_task_activation_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.recommend_damage_report_field_task_activation_modal_heading'))
            ->modalWidth('md');
    }
}
