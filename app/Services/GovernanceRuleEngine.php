<?php

namespace App\Services;

use App\Enums\GisFlagType;
use App\Models\DamageReport;

class GovernanceRuleEngine
{
    public function __construct(
        protected FieldTaskPolicyService $fieldTaskPolicyService
    ) {}

    /**
     * Evaluate governance rules and suggest field task if criteria met.
     *
     * @return array Suggested reasons for field task activation
     */
    public function evaluateReport(DamageReport $report): array
    {
        $suggestions = [];

        // 1. Damage severity = CRITICAL
        if ($this->isDamageCritical($report)) {
            $suggestions[] = [
                'rule' => 'critical_damage',
                'description' => 'Damage severity is CRITICAL — field verification recommended.',
            ];
        }

        // 2. GIS confidence < threshold
        if ($this->isGisConfidenceLow($report)) {
            $suggestions[] = [
                'rule' => 'low_gis_confidence',
                'description' => 'GIS confidence score is below threshold — field verification recommended.',
            ];
        }

        // 3. Random QC rule triggered (5-10%)
        if ($this->isRandomQcTriggered()) {
            $suggestions[] = [
                'rule' => 'random_qc',
                'description' => 'Random QC sampling triggered — field verification recommended.',
            ];
        }

        // 4. Report in sensitive location (schools, hospitals)
        if ($this->isInSensitiveLocation($report)) {
            $suggestions[] = [
                'rule' => 'sensitive_location',
                'description' => 'Report is in a sensitive location (school, hospital, etc.) — field verification recommended.',
            ];
        }

        return $suggestions;
    }

    /**
     * Check if auto-field task should be suggested.
     */
    public function shouldSuggestFieldTask(DamageReport $report): bool
    {
        return !empty($this->evaluateReport($report));
    }

    protected function isDamageCritical(DamageReport $report): bool
    {
        $criticalLevels = ['critical', 'CRITICAL', 'destroyed', 'DESTROYED', 'severe', 'SEVERE'];
        return in_array($report->initial_damage_level, $criticalLevels);
    }

    protected function isGisConfidenceLow(DamageReport $report): bool
    {
        $threshold = config('governance.gis_confidence_threshold', 60);

        return $report->gisFlags()
            ->whereNotNull('confidence_score')
            ->where('confidence_score', '<', $threshold)
            ->exists();
    }

    protected function isRandomQcTriggered(): bool
    {
        $rate = config('governance.qc_sampling_rate', 7); // 5-10%, default 7%
        return mt_rand(1, 100) <= $rate;
    }

    protected function isInSensitiveLocation(DamageReport $report): bool
    {
        $sensitiveKeywords = [
            'school',
            'hospital',
            'clinic',
            'university',
            'kindergarten',
            'مدرسة',
            'مستشفى',
            'عيادة',
            'جامعة',
            'روضة',
            'mosque',
            'church',
            'مسجد',
            'كنيسة',
            'shelter',
            'ملجأ',
        ];

        $text = strtolower(($report->description ?? '') . ' ' . ($report->address ?? ''));

        foreach ($sensitiveKeywords as $keyword) {
            if (str_contains($text, strtolower($keyword))) {
                return true;
            }
        }

        return false;
    }
}
