<?php

namespace App\Services;

use App\Models\DamageReport;
use Illuminate\Support\Collection;

class ConflictDetectionService
{
    /**
     * Proximity threshold in degrees (approx 50 meters).
     */
    protected float $proximityThreshold;

    public function __construct()
    {
        $this->proximityThreshold = config('governance.spatial_proximity_threshold', 0.0005);
    }

    /**
     * Detect spatial duplicates near a given report.
     */
    public function detectSpatialDuplicates(DamageReport $report): Collection
    {
        if (!$report->latitude || !$report->longitude) {
            return collect();
        }

        return DamageReport::where('id', '!=', $report->id)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereRaw(
                'ABS(latitude - ?) < ? AND ABS(longitude - ?) < ?',
                [$report->latitude, $this->proximityThreshold, $report->longitude, $this->proximityThreshold]
            )
            ->get();
    }

    /**
     * Detect conflicting field results for a report.
     */
    public function detectConflictingResults(DamageReport $report): bool
    {
        $fieldTask = $report->fieldTask;
        if (!$fieldTask) {
            return false;
        }

        $results = $fieldTask->reports()->pluck('result')->unique();
        return $results->count() > 1;
    }

    /**
     * Detect multiple objections on a report.
     */
    public function detectMultipleObjections(DamageReport $report): bool
    {
        $objectionCount = $report->notes()
            ->where(function ($q) {
                $q->where('content', 'LIKE', '%objection%')
                    ->orWhere('content', 'LIKE', '%اعتراض%')
                    ->orWhere('content', 'LIKE', '%appeal%')
                    ->orWhere('content', 'LIKE', '%طعن%');
            })
            ->count();

        return $objectionCount >= 2;
    }

    /**
     * Check all conflict conditions and return results.
     */
    public function detectAllConflicts(DamageReport $report): array
    {
        $conflicts = [];

        $duplicates = $this->detectSpatialDuplicates($report);
        if ($duplicates->isNotEmpty()) {
            $conflicts['spatial_duplicates'] = $duplicates->pluck('id')->toArray();
        }

        if ($this->detectConflictingResults($report)) {
            $conflicts['conflicting_results'] = true;
        }

        if ($this->detectMultipleObjections($report)) {
            $conflicts['multiple_objections'] = true;
        }

        return $conflicts;
    }
}
