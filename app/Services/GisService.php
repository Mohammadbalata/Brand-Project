<?php

namespace App\Services;

use App\Enums\GisFlagType;
use App\Enums\SpatialCorrectionStatus;
use App\Models\DamageReport;
use App\Models\GisFlag;
use App\Models\SpatialCorrectionRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GisService
{
    /**
     * Create a GIS flag on a damage report.
     * GIS officers can flag but CANNOT change report status.
     */
    public function createFlag(
        DamageReport $report,
        User $gisOfficer,
        GisFlagType $flagType,
        ?string $comment = null,
        ?float $confidenceScore = null
    ): GisFlag {
        return DB::transaction(function () use ($report, $gisOfficer, $flagType, $comment, $confidenceScore) {
            $flag = GisFlag::create([
                'damage_report_id' => $report->id,
                'flagged_by' => $gisOfficer->id,
                'flag_type' => $flagType->value,
                'comment' => $comment,
                'confidence_score' => $confidenceScore,
            ]);

            AuditService::logGisFlag($flag, $report, $flagType->value);

            return $flag;
        });
    }

    /**
     * GIS officer proposes a spatial correction.
     */
    public function proposeSpatialCorrection(
        DamageReport $report,
        User $gisOfficer,
        float $newLatitude,
        float $newLongitude,
        ?string $reason = null
    ): SpatialCorrectionRequest {
        return DB::transaction(function () use ($report, $gisOfficer, $newLatitude, $newLongitude, $reason) {
            $correction = SpatialCorrectionRequest::create([
                'damage_report_id' => $report->id,
                'proposed_by' => $gisOfficer->id,
                'old_latitude' => $report->latitude,
                'old_longitude' => $report->longitude,
                'new_latitude' => $newLatitude,
                'new_longitude' => $newLongitude,
                'status' => SpatialCorrectionStatus::PENDING->value,
                'reason' => $reason,
            ]);

            AuditService::logSpatialCorrection($correction, $report, 'spatial_correction_proposed');

            return $correction;
        });
    }

    /**
     * GENERAL_SUPERVISOR approves a spatial correction.
     * Updates the coordinates on the damage report with audit trail.
     */
    public function approveSpatialCorrection(
        SpatialCorrectionRequest $correction,
        User $approver
    ): SpatialCorrectionRequest {
        return DB::transaction(function () use ($correction, $approver) {
            $report = $correction->damageReport;

            // Update correction status
            $correction->update([
                'status' => SpatialCorrectionStatus::APPROVED->value,
                'approved_by' => $approver->id,
                'approved_at' => now(),
            ]);

            // Update damage report coordinates
            $oldLat = $report->latitude;
            $oldLng = $report->longitude;

            $report->update([
                'latitude' => $correction->new_latitude,
                'longitude' => $correction->new_longitude,
            ]);

            AuditService::logSpatialCorrection($correction, $report, 'spatial_correction_approved');

            AuditService::log(
                logName: 'damage_report',
                event: 'coordinates_updated',
                subject: $report,
                properties: [
                    'old_latitude' => $oldLat,
                    'old_longitude' => $oldLng,
                    'new_latitude' => $correction->new_latitude,
                    'new_longitude' => $correction->new_longitude,
                ],
                reason: "Spatial correction approved by {$approver->name}",
            );

            return $correction->fresh();
        });
    }

    /**
     * Reject a spatial correction.
     */
    public function rejectSpatialCorrection(
        SpatialCorrectionRequest $correction,
        User $rejector,
        ?string $reason = null
    ): SpatialCorrectionRequest {
        return DB::transaction(function () use ($correction, $rejector, $reason) {
            $correction->update([
                'status' => SpatialCorrectionStatus::REJECTED->value,
                'approved_by' => $rejector->id,
                'approved_at' => now(),
            ]);

            AuditService::logSpatialCorrection(
                $correction,
                $correction->damageReport,
                'spatial_correction_rejected'
            );

            return $correction->fresh();
        });
    }
}
