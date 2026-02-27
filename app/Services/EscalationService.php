<?php

namespace App\Services;

use App\Enums\DamageReportStatus;
use App\Enums\EscalationTrigger;
use App\Enums\FieldVerificationResult;
use App\Models\DamageReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EscalationService
{
    public function __construct(
        protected DamageReportWorkflowService $workflowService
    ) {}

    /**
     * Evaluate whether a report should be escalated.
     * Returns matching triggers or empty array.
     */
    public function evaluateEscalation(DamageReport $report): array
    {
        $triggers = [];

        // Legal impact — e.g., reported through official/legal channels
        if ($this->hasLegalImpact($report)) {
            $triggers[] = EscalationTrigger::LEGAL_IMPACT;
        }

        // Financial impact — high value damage
        if ($this->hasFinancialImpact($report)) {
            $triggers[] = EscalationTrigger::FINANCIAL_IMPACT;
        }

        // Conflict between reports
        if ($this->hasReportConflict($report)) {
            $triggers[] = EscalationTrigger::REPORT_CONFLICT;
        }

        // Dangerous condition found during field verification
        if ($this->hasDangerousCondition($report)) {
            $triggers[] = EscalationTrigger::DANGEROUS_CONDITION;
        }

        // Official objection filed
        if ($this->hasOfficialObjection($report)) {
            $triggers[] = EscalationTrigger::OFFICIAL_OBJECTION;
        }

        return $triggers;
    }

    /**
     * Escalate a damage report.
     */
    public function escalate(
        DamageReport $report,
        EscalationTrigger $trigger,
        User $user,
        string $reason
    ): DamageReport {
        return DB::transaction(function () use ($report, $trigger, $user, $reason) {
            $result = $this->workflowService->transitionTo(
                $report,
                DamageReportStatus::ESCALATED,
                $user,
                $reason
            );

            AuditService::logEscalation($report, $trigger->value, $reason);

            return $result;
        });
    }

    /**
     * Auto-escalate if triggers are detected.
     */
    public function autoEscalateIfNeeded(DamageReport $report, User $systemUser): bool
    {
        $triggers = $this->evaluateEscalation($report);

        if (!empty($triggers) && $report->status !== DamageReportStatus::ESCALATED) {
            $triggerNames = collect($triggers)->map(fn($t) => $t->value)->implode(', ');
            try {
                $this->escalate(
                    $report,
                    $triggers[0],
                    $systemUser,
                    "Auto-escalated due to: {$triggerNames}"
                );
                return true;
            } catch (\Exception) {
                return false;
            }
        }

        return false;
    }

    protected function hasLegalImpact(DamageReport $report): bool
    {
        $legalKeywords = ['legal', 'قانوني', 'court', 'محكمة', 'lawsuit', 'دعوى'];
        return $this->containsKeywords($report, $legalKeywords);
    }

    protected function hasFinancialImpact(DamageReport $report): bool
    {
        $criticalLevels = ['critical', 'CRITICAL', 'destroyed', 'DESTROYED'];
        return in_array($report->initial_damage_level, $criticalLevels);
    }

    protected function hasReportConflict(DamageReport $report): bool
    {
        // Check for conflicting field results
        $fieldTask = $report->fieldTask;
        if ($fieldTask) {
            $conflictingResults = $fieldTask->reports()
                ->where('result', '!=', $fieldTask->reports()->latest()->value('result'))
                ->exists();
            if ($conflictingResults) {
                return true;
            }
        }

        return false;
    }

    protected function hasDangerousCondition(DamageReport $report): bool
    {
        $fieldTask = $report->fieldTask;
        if (!$fieldTask) {
            return false;
        }

        return $fieldTask->reports()
            ->where('result', FieldVerificationResult::DANGEROUS->value)
            ->exists();
    }

    protected function hasOfficialObjection(DamageReport $report): bool
    {
        $objectionKeywords = ['objection', 'اعتراض', 'appeal', 'طعن', 'protest'];
        return $this->containsKeywords($report, $objectionKeywords);
    }

    protected function containsKeywords(DamageReport $report, array $keywords): bool
    {
        $description = strtolower($report->description ?? '');
        foreach ($keywords as $keyword) {
            if (str_contains($description, strtolower($keyword))) {
                return true;
            }
        }

        // Also check notes
        return $report->notes()
            ->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('content', 'LIKE', "%{$keyword}%");
                }
            })
            ->exists();
    }
}
