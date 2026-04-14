<?php

namespace App\Services;

use App\Enums\AdminRoles;
use App\Enums\DamageReportStatus;
use App\Exceptions\InvalidTransitionException;
use App\Exceptions\SeparationOfDutyException;
use App\Exceptions\UnauthorizedTransitionException;
use App\Models\DamageReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DamageReportWorkflowService
{
    /**
     * Allowed state transitions map.
     * Each key is a "from" status, with an array of allowed "to" statuses.
     */
    protected static array $transitions = [
        DamageReportStatus::SUBMITTED->value => [
            DamageReportStatus::UNDER_REVIEW->value,
            DamageReportStatus::NEED_COMPLETION->value,
            DamageReportStatus::PRE_APPROVED->value,
            DamageReportStatus::REJECTED->value,
            DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value,
            DamageReportStatus::ESCALATED->value,
        ],
        DamageReportStatus::UNDER_REVIEW->value => [
            DamageReportStatus::NEED_COMPLETION->value,
            DamageReportStatus::PRE_APPROVED->value,
            DamageReportStatus::REJECTED->value,
            DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value,
            DamageReportStatus::ESCALATED->value,
        ],
        DamageReportStatus::NEED_COMPLETION->value => [
            DamageReportStatus::SUBMITTED->value,
            DamageReportStatus::UNDER_REVIEW->value,
        ],
        DamageReportStatus::PRE_APPROVED->value => [
            DamageReportStatus::APPROVED->value,
            DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value,
            DamageReportStatus::ESCALATED->value,
        ],
        DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value => [
            DamageReportStatus::FIELD_VERIFICATION_IN_PROGRESS->value,
            DamageReportStatus::ESCALATED->value,
        ],
        DamageReportStatus::FIELD_VERIFICATION_IN_PROGRESS->value => [
            DamageReportStatus::FIELD_VERIFIED->value,
            DamageReportStatus::ESCALATED->value,
        ],
        DamageReportStatus::FIELD_VERIFIED->value => [
            DamageReportStatus::APPROVED->value,
            DamageReportStatus::REJECTED->value,
            DamageReportStatus::ESCALATED->value,
        ],
        DamageReportStatus::APPROVED->value => [],
        DamageReportStatus::REJECTED->value => [
            DamageReportStatus::ESCALATED->value,
        ],
        DamageReportStatus::ESCALATED->value => [
            DamageReportStatus::APPROVED->value,
            DamageReportStatus::REJECTED->value,
        ],
    ];

    /**
     * Which roles are allowed to perform specific transitions.
     * Format: 'FROM->TO' => ['role1', 'role2']
     */
    protected static array $transitionRoles = [
        // District Supervisor (مشرف حي) can move to UNDER_REVIEW, NEED_COMPLETION
        DamageReportStatus::SUBMITTED->value . '->' . DamageReportStatus::UNDER_REVIEW->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::SUBMITTED->value . '->' . DamageReportStatus::NEED_COMPLETION->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::SUBMITTED->value . '->' . DamageReportStatus::PRE_APPROVED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::SUBMITTED->value . '->' . DamageReportStatus::REJECTED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::SUBMITTED->value . '->' . DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::SUBMITTED->value . '->' . DamageReportStatus::ESCALATED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],

        DamageReportStatus::UNDER_REVIEW->value . '->' . DamageReportStatus::NEED_COMPLETION->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::UNDER_REVIEW->value . '->' . DamageReportStatus::PRE_APPROVED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::UNDER_REVIEW->value . '->' . DamageReportStatus::REJECTED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::UNDER_REVIEW->value . '->' . DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::UNDER_REVIEW->value . '->' . DamageReportStatus::ESCALATED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],

        DamageReportStatus::NEED_COMPLETION->value . '->' . DamageReportStatus::SUBMITTED->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::NEED_COMPLETION->value . '->' . DamageReportStatus::UNDER_REVIEW->value => [AdminRoles::DISTRICT_SUPERVISOR->value, AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],

        DamageReportStatus::PRE_APPROVED->value . '->' . DamageReportStatus::APPROVED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::PRE_APPROVED->value . '->' . DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::PRE_APPROVED->value . '->' . DamageReportStatus::ESCALATED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],

        // Only general_supervisor (مشرف الأحياء) can activate field verification
        DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value . '->' . DamageReportStatus::FIELD_VERIFICATION_IN_PROGRESS->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::FIELD_VERIFICATION_REQUIRED->value . '->' . DamageReportStatus::ESCALATED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],

        // Only FIELD_TEAM (عضو فريق ميداني) can complete field task (moves to FIELD_VERIFIED)
        DamageReportStatus::FIELD_VERIFICATION_IN_PROGRESS->value . '->' . DamageReportStatus::FIELD_VERIFIED->value => [AdminRoles::FIELD_TEAM_MEMBER->value],
        DamageReportStatus::FIELD_VERIFICATION_IN_PROGRESS->value . '->' . DamageReportStatus::ESCALATED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],

        // Only general_supervisor (مشرف الأحياء) can approve field result
        DamageReportStatus::FIELD_VERIFIED->value . '->' . DamageReportStatus::APPROVED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::FIELD_VERIFIED->value . '->' . DamageReportStatus::REJECTED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::FIELD_VERIFIED->value . '->' . DamageReportStatus::ESCALATED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],

        // Escalated — only super_admin (مشرف النظام) can finalize
        DamageReportStatus::ESCALATED->value . '->' . DamageReportStatus::APPROVED->value => [AdminRoles::SUPER_ADMIN->value],
        DamageReportStatus::ESCALATED->value . '->' . DamageReportStatus::REJECTED->value => [AdminRoles::SUPER_ADMIN->value],

        // REJECTED can be escalated
        DamageReportStatus::REJECTED->value . '->' . DamageReportStatus::ESCALATED->value => [AdminRoles::GENERAL_SUPERVISOR->value, AdminRoles::SUPER_ADMIN->value],
    ];

    /**
     * Central state transition method.
     *
     * @throws InvalidTransitionException
     * @throws UnauthorizedTransitionException
     * @throws SeparationOfDutyException
     */
    public function transitionTo(
        DamageReport $report,
        DamageReportStatus $newStatus,
        User $user,
        string $reason
    ): DamageReport {
        $currentStatus = $report->status;
        $from = $currentStatus->value;
        $to = $newStatus->value;

        // 1. Validate transition is allowed
        $this->validateTransition($from, $to);

        // 2. Validate user role permission
        $this->validateRolePermission($user, $from, $to);

        // 3. Validate separation of duties
        $this->validateSeparationOfDuties($report, $user, $newStatus);

        // 4. Execute transition in a transaction
        return DB::transaction(function () use ($report, $currentStatus, $newStatus, $user, $reason) {
            $oldStatus = $currentStatus->value;

            $report->update(['status' => $newStatus->value]);

            // 5. Log audit
            AuditService::logStatusChange(
                subject: $report,
                oldStatus: $oldStatus,
                newStatus: $newStatus->value,
                reason: $reason,
                logName: 'damage_report',
            );

            return $report->fresh();
        });
    }

    /**
     * Check if a transition from one status to another is valid.
     */
    protected function validateTransition(string $from, string $to): void
    {
        $allowed = static::$transitions[$from] ?? [];

        if (!in_array($to, $allowed)) {
            throw new InvalidTransitionException($from, $to);
        }
    }

    /**
     * Check if the user has the right role for this specific transition.
     */
    protected function validateRolePermission(User $user, string $from, string $to): void
    {
        $key = "{$from}->{$to}";
        $allowedRoles = static::$transitionRoles[$key] ?? [];

        if (empty($allowedRoles)) {
            throw new UnauthorizedTransitionException('unknown', $from, $to);
        }

        if (!$user->hasAnyRole($allowedRoles)) {
            $userRoles = $user->getRoleNames()->implode(', ');
            throw new UnauthorizedTransitionException($userRoles, $from, $to);
        }
    }

    /**
     * Enforce separation of duties rules.
     */
    protected function validateSeparationOfDuties(DamageReport $report, User $user, DamageReportStatus $newStatus): void
    {
        // Rule: User who activated field task cannot approve the field result
        if (in_array($newStatus, [DamageReportStatus::APPROVED, DamageReportStatus::REJECTED])) {
            $fieldTask = $report->fieldTask;
            if ($fieldTask && $fieldTask->activated_by === $user->id) {
                throw new SeparationOfDutyException(
                    'The user who activated the field task cannot approve/reject the result.'
                );
            }
        }

        // Rule: User who recommended an action cannot do final approval
        if (in_array($newStatus, [DamageReportStatus::APPROVED, DamageReportStatus::REJECTED])) {
            $hasRecommendedAny = $report->recommendations()
                ->where('user_id', $user->id)
                ->exists();

            if ($hasRecommendedAny) {
                throw new SeparationOfDutyException(
                    'The user who made a recommendation cannot perform final approval or rejection.'
                );
            }
        }
    }

    /**
     * Check if a specific transition is allowed (used for UI visibility).
     */
    public function canTransitionTo(DamageReport $report, DamageReportStatus $newStatus, User $user): bool
    {
        try {
            $from = $report->status->value;
            $to = $newStatus->value;

            $this->validateTransition($from, $to);
            $this->validateRolePermission($user, $from, $to);
            $this->validateSeparationOfDuties($report, $user, $newStatus);

            return true;
        } catch (\Exception) {
            return false;
        }
    }

    /**
     * Get all available transitions for the current report and user.
     */
    public function getAvailableTransitions(DamageReport $report, User $user): array
    {
        $available = [];
        $from = $report->status->value;
        $allowedStatuses = static::$transitions[$from] ?? [];

        foreach ($allowedStatuses as $toValue) {
            $status = DamageReportStatus::from($toValue);
            if ($this->canTransitionTo($report, $status, $user)) {
                $available[] = $status;
            }
        }

        return $available;
    }
}
