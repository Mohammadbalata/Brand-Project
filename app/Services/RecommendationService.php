<?php

namespace App\Services;

use App\Enums\DamageReportStatus;
use App\Enums\RecommendationTypes;
use App\Models\DamageReport;
use App\Models\Recommendation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RecommendationService
{
    public function __construct(
        protected DamageReportWorkflowService $workflowService,
        protected FieldExecutionService $fieldExecutionService
    ) {}

    /**
     * Create a recommendation (does NOT change status directly).
     */
    public function createRecommendation(
        DamageReport $report,
        User $user,
        RecommendationTypes $type,
        string $notes
    ): Recommendation {
        return DB::transaction(function () use ($report, $user, $type, $notes) {
            $recommendation = Recommendation::create([
                'damage_report_id' => $report->id,
                'user_id' => $user->id,
                'type' => $type->value,
                'notes' => $notes,
            ]);

            $this->workflowService->transitionTo(
                $report,
                DamageReportStatus::UNDER_REVIEW,
                $user,
                'Recommendation created: ' . $type->value
            );

            AuditService::logRecommendation($recommendation, $type->value);

            return $recommendation;
        });
    }

    /**
     * Approve a recommendation and trigger the corresponding status change.
     */
    public function approveRecommendation(
        Recommendation $recommendation,
        User $approver,
        string $reason = '',
        array $assignmentData = []
    ): Recommendation {
        SeparationOfDutyService::validateRecommenderNotApproverOfSpecificRecommendation($recommendation, $approver);

        return DB::transaction(function () use ($recommendation, $approver, $reason, $assignmentData) {
            $recommendation->update([
                'is_approved' => true,
                'approved_by' => $approver->id,
                'approved_at' => now(),
            ]);

            AuditService::logRecommendation(
                $recommendation,
                $recommendation->type->value,
                'recommendation_approved'
            );

            // Special handling for Field Task Activation
            $report = $recommendation->damageReport;
            if ($recommendation->type === RecommendationTypes::ACTIVATE_FIELD_TASK && !empty($assignmentData)) {
                $this->fieldExecutionService->createFieldTask(
                    $report,
                    $approver,
                    $assignmentData['team_id'],
                    $assignmentData['priority'] ?? 'medium',
                    $reason ?: "Recommendation approved: {$recommendation->notes}"
                );
            }

            // Trigger status change based on recommendation type
            $targetStatus = $this->getTargetStatus($recommendation->type);

            if ($targetStatus) {
                $this->workflowService->transitionTo(
                    $report,
                    $targetStatus,
                    $approver,
                    $reason ?: "Approved recommendation: {$recommendation->type->value}"
                );
            }

            return $recommendation->fresh();
        });
    }

    /**
     * Map recommendation type to target status.
     */
    protected function getTargetStatus(RecommendationTypes $type): ?DamageReportStatus
    {
        return match ($type) {
            RecommendationTypes::PREAPPROVAL => DamageReportStatus::PRE_APPROVED,
            RecommendationTypes::REJECTION => DamageReportStatus::REJECTED,
            RecommendationTypes::ACTIVATE_FIELD_TASK => DamageReportStatus::FIELD_VERIFICATION_REQUIRED,
            RecommendationTypes::REQUEST_COMPLETION => DamageReportStatus::NEED_COMPLETION,
            RecommendationTypes::GIS_CORRECTION => null, // GIS corrections don't change status
        };
    }
}
