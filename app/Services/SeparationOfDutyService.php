<?php

namespace App\Services;

use App\Exceptions\SeparationOfDutyException;
use App\Models\DamageReport;
use App\Models\FieldTask;
use App\Models\FieldTaskReport;
use App\Models\User;

class SeparationOfDutyService
{
    /**
     * Validate that the user who activates a task is not the same user who approves it.
     */
    public static function validateActivatorNotApprover(FieldTask $fieldTask, User $approver): void
    {
        if ($fieldTask->activated_by === $approver->id) {
            throw new SeparationOfDutyException(
                'The user who activated this field task cannot approve it.'
            );
        }
    }

    /**
     * Validate that the field team cannot approve their own report.
     */
    public static function validateFieldTeamCannotApproveSelf(FieldTaskReport $fieldReport, User $approver): void
    {
        if ($fieldReport->submitted_by === $approver->id) {
            throw new SeparationOfDutyException(
                'Field team members cannot approve their own report.'
            );
        }
    }

    /**
     * Validate that district supervisor cannot modify field report.
     */
    public static function validateDistrictSupervisorCannotModifyFieldTaskReport(User $user): void
    {
        if ($user->hasRole(AdminRoles::DISTRICT_SUPERVISOR->value)) {
            throw new SeparationOfDutyException(
                'District supervisors cannot modify field reports.'
            );
        }
    }

    /**
     * Validate that the recommender is not the final approver.
     */
    public static function validateRecommenderNotApprover(DamageReport $report, User $approver): void
    {
        $hasRecommended = $report->recommendations()
            ->where('user_id', $approver->id)
            ->exists();

        if ($hasRecommended) {
            throw new SeparationOfDutyException(
                'The user who made a recommendation cannot perform final approval on the same report.'
            );
        }
    }

    /**
     * Validate that the user who created a recommendation is not the same user who approves it.
     */
    public static function validateRecommenderNotApproverOfSpecificRecommendation(\App\Models\Recommendation $recommendation, User $approver): void
    {
        if ($recommendation->user_id === $approver->id) {
            throw new SeparationOfDutyException(
                'The user who created this recommendation cannot approve it.'
            );
        }
    }
}
