<?php

namespace App\Filament\Actions;

use App\Enums\FieldTaskPriority;
use App\Models\FieldTask;
use App\Models\FieldTeam;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ActivateFieldTaskAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'Activate Field Task';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('app.activate_field_task'))
            ->visible(fn($record): bool => !$record->fieldTask()->exists() && auth()->user()->can('Activate:FieldTask'))
            ->icon('heroicon-o-clipboard-document-check')
            ->schema([
                Select::make('field_team_id')
                    ->label(__('app.field_team'))
                    ->options(function ($record) {
                        return FieldTeam::where('is_active', true)
                            ->where('neighborhood_id', $record->neighborhood_id)
                            ->pluck('name', 'id');
                    })
                    ->required()
                    ->searchable(),
                Select::make('priority')
                    ->label(__('app.priority'))
                    ->options(FieldTaskPriority::options())
                    ->required()
                    ->default(FieldTaskPriority::MEDIUM),
                Textarea::make('notes')
                    ->label(__('app.activation_reason'))
                    ->required(),

            ])
            ->action(function (array $data, $record): void {
                $fieldTeam = FieldTeam::find($data['field_team_id']);

                Notification::make()
                    ->title(__('app.database_notifications.field_task_assigned_to_team', [], 'ar'))
                    ->body(__('app.database_notifications.field_task_assigned_to_team_body', ['reprot_code' => $record->report_code], 'ar'))
                    ->icon('heroicon-o-user-plus')
                    ->sendToDatabase($fieldTeam->users);


                FieldTask::create([
                    'damage_report_id' => $record->id,
                    'assigned_team_id' => $data['field_team_id'],
                    'priority' => $data['priority'],
                    'sla_hours' => 24,
                    'activation_reason' => $data['notes'],
                    'activated_by' => Auth::id(),
                ]);

                Notification::make()
                    ->title(__('app.field_task_activated_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.activate_field_task_modal_heading'))
            ->modalSubmitActionLabel(__('app.activate_field_task_modal_submit_action_label'));
    }
}
