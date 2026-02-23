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
            auth()->user()->can('Create:Recommendation')
                && $record->status == DamageReportStatus::SUBMITTED
                && !$record->recommendations()->where('user_id', auth()->id())
                    ->exists())
            ->icon('heroicon-o-x-circle')
            ->color('warning')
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
                    'type' => RecommendationTypes::REJECTION->value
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
                    ->title(__('app.recommend_damage_report_rejection_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.recommend_damage_report_rejection_modal_heading'))
            ->modalWidth('md');
    }
}
