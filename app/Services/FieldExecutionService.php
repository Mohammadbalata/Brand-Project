<?php

namespace App\Services;

use App\Enums\FieldTaskStatus;
use App\Enums\FieldVerificationResult;
use App\Enums\NotificationType;
use App\Models\DamageReport;
use App\Models\FieldTask;
use App\Models\FieldTaskReport;
use App\Models\FieldTeam;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;

class FieldExecutionService
{
    /**
     * Create and assign a field task.
     * Automatically assigns to the team with the least uncompleted tasks.
     */
    public function createFieldTask(
        DamageReport $report,
        User $activator,
        string $priority,
        string $reason,
        int $slaHours = 24
    ): FieldTask {
        return DB::transaction(function () use ($report, $activator, $priority, $reason, $slaHours) {
            // Select active team with the least PENDING or IN_PROGRESS tasks
            $team = FieldTeam::where('is_active', true)
                ->withCount(['tasks' => function ($query) {
                    $query->whereIn('status', [
                        FieldTaskStatus::PENDING,
                        FieldTaskStatus::IN_PROGRESS
                    ]);
                }])
                ->orderBy('tasks_count', 'asc')
                ->first();

            if (!$team) {
                throw new \RuntimeException('No active field teams available for assignment.');
            }

            $fieldTask = FieldTask::create([
                'damage_report_id' => $report->id,
                'assigned_team_id' => $team->id,
                'priority' => $priority,
                'sla_hours' => $slaHours,
                'status' => FieldTaskStatus::PENDING,
                'activation_reason' => $reason,
                'activated_by' => $activator->id,
                'sla_deadline' => now()->addHours($slaHours),
            ]);

            sendDatabaseNotification(
                $team->users,
                __('app.database_notifications.field_task_assigned_to_team', [], 'ar'),
                __('app.database_notifications.field_task_assigned_to_team_body', ['reprot_code' => $report->report_code], 'ar'),
                'heroicon-o-user-plus',
                NotificationType::Success
            );

            AuditService::logFieldTaskActivation($fieldTask, $report, $reason);

            return $fieldTask;
        });
    }

    /**
     * Submit a field report from the field team.
     * Auto-captures timestamp and validates required fields.
     */
    public function submitFieldTaskReport(
        FieldTask $fieldTask,
        User $executor,
        array $data
    ): FieldTaskReport {
        // Validate required fields
        $this->validateRequiredFields($data);

        // Validate executor belongs to the assigned team
        $this->validateExecutorBelongsToTeam($fieldTask, $executor);

        return DB::transaction(function () use ($fieldTask, $executor, $data) {
            $fieldReport = FieldTaskReport::create([
                'field_task_id' => $fieldTask->id,
                'damage_report_id' => $fieldTask->damage_report_id,
                'field_team_id' => $fieldTask->assigned_team_id,
                'submitted_by' => $executor->id,
                'arrived_at' => $data['arrived_at'] ?? now(),
                'left_at' => $data['left_at'] ?? now(),
                'actual_latitude' => $data['actual_latitude'] ?? null,
                'actual_longitude' => $data['actual_longitude'] ?? null,
                'gps_confirmed_latitude' => $data['gps_confirmed_latitude'] ?? $data['actual_latitude'] ?? null,
                'gps_confirmed_longitude' => $data['gps_confirmed_longitude'] ?? $data['actual_longitude'] ?? null,
                'result' => $data['result'],
                'final_damage_level' => $data['final_damage_level'] ?? null,
                'recommendations' => $data['recommendations'] ?? null,
                'photos' => $data['photos'] ?? [],
                'is_locked' => true, // Lock immediately after submission
            ]);

            // Update field task status
            $fieldTask->update([
                'status' => FieldTaskStatus::COMPLETED->value,
                'completed_at' => now(),
            ]);

            AuditService::log(
                logName: 'field_task',
                event: 'field_report_submitted',
                subject: $fieldReport,
                properties: [
                    'field_task_id' => $fieldTask->id,
                    'result' => $data['result'],
                ],
                reason: 'Field report submitted and locked',
            );

            return $fieldReport;
        });
    }

    /**
     * Request correction on a locked field report.
     * Does NOT unlock the original — creates an audit entry for the correction request.
     */
    public function requestCorrection(
        FieldTaskReport $fieldReport,
        User $requester,
        string $reason
    ): void {
        AuditService::log(
            logName: 'field_task',
            event: 'field_report_correction_requested',
            subject: $fieldReport,
            properties: [
                'field_task_id' => $fieldReport->field_task_id,
                'requested_by' => $requester->id,
            ],
            reason: $reason,
        );
    }

    /**
     * Approve a field task result (by GENERAL_SUPERVISOR).
     */
    public function approveFieldResult(
        FieldTask $fieldTask,
        User $approver,
        string $reason = ''
    ): FieldTask {
        // Separation of duties check
        SeparationOfDutyService::validateActivatorNotApprover($fieldTask, $approver);

        // Check field report exists
        $fieldReport = $fieldTask->reports()->latest()->first();
        if ($fieldReport) {
            SeparationOfDutyService::validateFieldTeamCannotApproveSelf($fieldReport, $approver);
        }

        return DB::transaction(function () use ($fieldTask, $approver, $reason) {
            $fieldTask->update([
                'status' => FieldTaskStatus::APPROVED->value,
                'approved_by' => $approver->id,
            ]);

            AuditService::log(
                logName: 'field_task',
                event: 'field_task_approved',
                subject: $fieldTask,
                properties: [
                    'approved_by' => $approver->id,
                ],
                reason: $reason,
            );

            return $fieldTask->fresh();
        });
    }

    /**
     * Reject a field task result.
     */
    public function rejectFieldResult(
        FieldTask $fieldTask,
        User $rejector,
        string $reason
    ): FieldTask {
        SeparationOfDutyService::validateActivatorNotApprover($fieldTask, $rejector);

        return DB::transaction(function () use ($fieldTask, $rejector, $reason) {
            $fieldTask->update([
                'status' => FieldTaskStatus::REJECTED->value,
            ]);

            AuditService::log(
                logName: 'field_task',
                event: 'field_task_rejected',
                subject: $fieldTask,
                properties: [
                    'rejected_by' => $rejector->id,
                ],
                reason: $reason,
            );

            return $fieldTask->fresh();
        });
    }

    protected function validateRequiredFields(array $data): void
    {
        $required = ['result'];

        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field [{$field}] is required for field report submission.");
            }
        }

        // Validate result is valid enum value
        FieldVerificationResult::from($data['result']);
    }

    protected function validateExecutorBelongsToTeam(FieldTask $fieldTask, User $executor): void
    {
        $teamMemberIds = $fieldTask->fieldTeam->members()->pluck('user_id')->toArray();

        if (!in_array($executor->id, $teamMemberIds)) {
            throw new \RuntimeException('Executor does not belong to the assigned field team.');
        }
    }
}
