<?php

namespace App\Filament\Actions;

use App\Enums\FieldTaskPriority;
use App\Enums\NotificationType;
use App\Models\FieldTeam;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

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
            ->visible(fn($record): bool => !$record->fieldTask()->exists() && checkPermission('Activate:FieldTask'))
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
                $fieldTaskPolicy = app(\App\Services\FieldTaskPolicyService::class);
                $workflow = app(\App\Services\DamageReportWorkflowService::class);

                // Validate activation against governance policy
                $validation = $fieldTaskPolicy->validateActivation($record, $data['notes']);
                if (!$validation['allowed']) {
                    Notification::make()
                        ->title(__('app.activation_denied'))
                        ->body($validation['reason'])
                        ->danger()
                        ->send();
                    return;
                }

                \Illuminate\Support\Facades\DB::transaction(function () use ($data, $record, $workflow) {
                    $fieldTeam = FieldTeam::find($data['field_team_id']);

                    // Create the task via service
                    $fieldTask = app(\App\Services\FieldExecutionService::class)->createFieldTask(
                        $record,
                        authPanelUser(),
                        $data['field_team_id'],
                        $data['priority'],
                        $data['notes']
                    );

                    // Transition the report status
                    $workflow->transitionTo(
                        $record,
                        \App\Enums\DamageReportStatus::FIELD_VERIFICATION_REQUIRED,
                        authPanelUser(),
                        "Field verification activated: " . $data['notes']
                    );

                    sendDatabaseNotification(
                        $fieldTeam->users,
                        __('app.database_notifications.field_task_assigned_to_team', [], 'ar'),
                        __('app.database_notifications.field_task_assigned_to_team_body', ['reprot_code' => $record->report_code], 'ar'),
                        'heroicon-o-user-plus',
                        NotificationType::Success
                    );
                });

                Notification::make()
                    ->title(__('app.field_task_activated_successfully'))
                    ->success()
                    ->send();
            })
            ->modalHeading(__('app.activate_field_task_modal_heading'))
            ->modalSubmitActionLabel(__('app.activate_field_task_modal_submit_action_label'));
    }
}
