<?php

namespace App\Services;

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
        'SUBMITTED' => [
            'UNDER_REVIEW',
            'NEED_COMPLETION',
            'PRE_APPROVED',
            'REJECTED',
            'FIELD_VERIFICATION_REQUIRED',
            'ESCALATED',
        ],
        'UNDER_REVIEW' => [
            'NEED_COMPLETION',
            'PRE_APPROVED',
            'REJECTED',
            'FIELD_VERIFICATION_REQUIRED',
            'ESCALATED',
        ],
        'NEED_COMPLETION' => [
            'SUBMITTED',
            'UNDER_REVIEW',
        ],
        'PRE_APPROVED' => [
            'APPROVED',
            'FIELD_VERIFICATION_REQUIRED',
            'ESCALATED',
        ],
        'FIELD_VERIFICATION_REQUIRED' => [
            'FIELD_VERIFICATION_IN_PROGRESS',
            'ESCALATED',
        ],
        'FIELD_VERIFICATION_IN_PROGRESS' => [
            'FIELD_VERIFIED',
            'ESCALATED',
        ],
        'FIELD_VERIFIED' => [
            'APPROVED',
            'REJECTED',
            'ESCALATED',
        ],
        'APPROVED' => [],
        'REJECTED' => [
            'ESCALATED',
        ],
        'ESCALATED' => [
            'APPROVED',
            'REJECTED',
        ],
    ];

    /**
     * Which roles are allowed to perform specific transitions.
     * Format: 'FROM->TO' => ['role1', 'role2']
     */
    protected static array $transitionRoles = [
        // District Supervisor (مشرف حي) can move to UNDER_REVIEW, NEED_COMPLETION
        'SUBMITTED->UNDER_REVIEW' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'SUBMITTED->NEED_COMPLETION' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'SUBMITTED->PRE_APPROVED' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'SUBMITTED->REJECTED' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'SUBMITTED->FIELD_VERIFICATION_REQUIRED' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'SUBMITTED->ESCALATED' => ['district_supervisor', 'general_supervisor', 'super_admin'],

        'UNDER_REVIEW->NEED_COMPLETION' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'UNDER_REVIEW->PRE_APPROVED' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'UNDER_REVIEW->REJECTED' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'UNDER_REVIEW->FIELD_VERIFICATION_REQUIRED' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'UNDER_REVIEW->ESCALATED' => ['district_supervisor', 'general_supervisor', 'super_admin'],

        'NEED_COMPLETION->SUBMITTED' => ['district_supervisor', 'general_supervisor', 'super_admin'],
        'NEED_COMPLETION->UNDER_REVIEW' => ['district_supervisor', 'general_supervisor', 'super_admin'],

        'PRE_APPROVED->APPROVED' => ['general_supervisor', 'super_admin'],
        'PRE_APPROVED->FIELD_VERIFICATION_REQUIRED' => ['general_supervisor', 'super_admin'],
        'PRE_APPROVED->ESCALATED' => ['general_supervisor', 'super_admin'],

        // Only general_supervisor (مشرف الأحياء) can activate field verification
        'FIELD_VERIFICATION_REQUIRED->FIELD_VERIFICATION_IN_PROGRESS' => ['general_supervisor', 'super_admin'],
        'FIELD_VERIFICATION_REQUIRED->ESCALATED' => ['general_supervisor', 'super_admin'],

        // Only FIELD_TEAM (عضو فريق ميداني) can complete field task (moves to FIELD_VERIFIED)
        'FIELD_VERIFICATION_IN_PROGRESS->FIELD_VERIFIED' => ['field_team_member'],
        'FIELD_VERIFICATION_IN_PROGRESS->ESCALATED' => ['general_supervisor', 'super_admin'],

        // Only general_supervisor (مشرف الأحياء) can approve field result
        'FIELD_VERIFIED->APPROVED' => ['general_supervisor', 'super_admin'],
        'FIELD_VERIFIED->REJECTED' => ['general_supervisor', 'super_admin'],
        'FIELD_VERIFIED->ESCALATED' => ['general_supervisor', 'super_admin'],

        // Escalated — only super_admin (مشرف النظام) can finalize
        'ESCALATED->APPROVED' => ['super_admin'],
        'ESCALATED->REJECTED' => ['super_admin'],

        // REJECTED can be escalated
        'REJECTED->ESCALATED' => ['general_supervisor', 'super_admin'],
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
