<?php

namespace App\Services;

use App\Enums\GisFlagType;
use App\Models\DamageReport;
use App\Models\GisFlag;

class FieldTaskPolicyService
{
    /**
     * Activation criteria for field tasks.
     * A field task can only be activated when at least one condition is met.
     */
    public function canActivateFieldTask(DamageReport $report): array
    {
        $reasons = [];

        // 1. Severe damage
        if ($this->isSevereDamage($report)) {
            $reasons[] = 'severe_damage';
        }

        // 2. GIS flag conflict
        if ($this->hasGisFlagConflict($report)) {
            $reasons[] = 'gis_flag_conflict';
        }

        // 3. Duplicate suspicion
        if ($this->hasDuplicateSuspicion($report)) {
            $reasons[] = 'duplicate_suspicion';
        }

        // 4. Formal objection
        if ($this->hasFormalObjection($report)) {
            $reasons[] = 'formal_objection';
        }

        // 5. Random QC sample
        if ($this->isRandomQcSample($report)) {
            $reasons[] = 'random_qc_sample';
        }

        // 6. Public safety risk
        if ($this->isPublicSafetyRisk($report)) {
            $reasons[] = 'public_safety_risk';
        }

        return $reasons;
    }

    /**
     * Check if field task activation is allowed.
     */
    public function isActivationAllowed(DamageReport $report): bool
    {
        return !empty($this->canActivateFieldTask($report));
    }

    /**
     * Validate activation and return status array.
     */
    public function validateActivation(DamageReport $report, ?string $notes = null): array
    {
        $reasons = $this->canActivateFieldTask($report);
        if (empty($reasons)) {
            return [
                'allowed' => false,
                'reason' => __('app.activation_policy_not_met'),
            ];
        }

        return [
            'allowed' => true,
            'reasons' => $reasons,
        ];
    }

    protected function isSevereDamage(DamageReport $report): bool
    {
        $criticalLevels = ['critical', 'CRITICAL', 'severe', 'SEVERE', 'destroyed', 'DESTROYED'];
        return in_array($report->initial_damage_level->value, $criticalLevels);
    }

    protected function hasGisFlagConflict(DamageReport $report): bool
    {
        return $report->gisFlags()
            ->whereIn('flag_type', [
                GisFlagType::LOCATION_INACCURATE->value,
                GisFlagType::SPATIAL_DUPLICATE->value,
            ])
            ->exists();
    }

    protected function hasDuplicateSuspicion(DamageReport $report): bool
    {
        return $report->gisFlags()
            ->where('flag_type', GisFlagType::SPATIAL_DUPLICATE->value)
            ->exists();
    }

    protected function hasFormalObjection(DamageReport $report): bool
    {
        // Check if there's a note with objection keyword or a specific flag
        return $report->notes()
            ->where('note', 'LIKE', '%objection%')
            ->orWhere('note', 'LIKE', '%اعتراض%')
            ->exists();
    }

    protected function isRandomQcSample(DamageReport $report): bool
    {
        // 5-10% random sampling rate
        $rate = config('governance.qc_sampling_rate', 7); // default 7%
        return (mt_rand(1, 100) <= $rate);
    }

    protected function isPublicSafetyRisk(DamageReport $report): bool
    {
        $sensitiveKeywords = ['school', 'hospital', 'مدرسة', 'مستشفى', 'mosque', 'مسجد', 'church', 'كنيسة'];
        $description = strtolower($report->description ?? '');
        $address = strtolower($report->address ?? '');

        foreach ($sensitiveKeywords as $keyword) {
            if (str_contains($description, $keyword) || str_contains($address, $keyword)) {
                return true;
            }
        }

        return false;
    }
}
