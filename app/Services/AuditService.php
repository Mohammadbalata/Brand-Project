<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Log an audit entry using spatie/laravel-activitylog.
     *
     * @param  string       $logName     Log channel name (e.g., 'damage_report', 'field_task')
     * @param  string       $event       Event description (e.g., 'status_changed', 'field_task_activated')
     * @param  Model|null   $subject     The Eloquent model being acted upon
     * @param  array        $properties  Additional properties to log
     * @param  string|null  $reason      Reason for the action
     * @return \Spatie\Activitylog\Models\Activity
     */
    public static function log(
        string $logName,
        string $event,
        ?Model $subject = null,
        array $properties = [],
        ?string $reason = null
    ): \Spatie\Activitylog\Models\Activity {
        $logger = activity($logName)
            ->event($event)
            ->withProperties(array_merge($properties, [
                'ip_address' => Request::ip(),
                'reason' => $reason,
            ]));

        if (Auth::check()) {
            $logger->causedBy(Auth::user());
        }

        if ($subject) {
            $logger->performedOn($subject);
        }

        return $logger->log($event);
    }

    /**
     * Log a status change specifically.
     */
    public static function logStatusChange(
        Model $subject,
        string $oldStatus,
        string $newStatus,
        string $reason,
        string $logName = 'damage_report'
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: $logName,
            event: 'status_changed',
            subject: $subject,
            properties: [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ],
            reason: $reason,
        );
    }

    /**
     * Log move damage report to next stage.
     */
    public static function logMoveDamageReportToNextStage(
        Model $subject,
        string $oldStage,
        string $newStage,
        string $reason,
        string $logName = 'damage_report'
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: $logName,
            event: 'move_to_next_stage',
            subject: $subject,
            properties: [
                'old_stage' => $oldStage,
                'new_stage' => $newStage,
            ],
            reason: $reason,
        );
    }

    /**
     * Log a field task activation.
     */
    public static function logFieldTaskActivation(
        Model $fieldTask,
        Model $damageReport,
        string $reason
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: 'field_task',
            event: 'field_task_activated',
            subject: $fieldTask,
            properties: [
                'damage_report_id' => $damageReport->id,
                'report_code' => $damageReport->report_code,
            ],
            reason: $reason,
        );
    }

    /**
     * Log an escalation event.
     */
    public static function logEscalation(
        Model $damageReport,
        string $trigger,
        string $reason
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: 'escalation',
            event: 'report_escalated',
            subject: $damageReport,
            properties: [
                'trigger' => $trigger,
            ],
            reason: $reason,
        );
    }

    /**
     * Log a GIS flag event.
     */
    public static function logGisFlag(
        Model $gisFlag,
        Model $damageReport,
        string $flagType
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: 'gis',
            event: 'gis_flag_created',
            subject: $gisFlag,
            properties: [
                'damage_report_id' => $damageReport->id,
                'flag_type' => $flagType,
            ],
        );
    }

    /**
     * Log a recommendation event.
     */
    public static function logRecommendation(
        Model $recommendation,
        string $type,
        string $event = 'recommendation_created'
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: 'recommendation',
            event: $event,
            subject: $recommendation,
            properties: [
                'type' => $type,
            ],
        );
    }

    /**
     * Log a spatial correction event.
     */
    public static function logSpatialCorrection(
        Model $correction,
        Model $damageReport,
        string $event = 'spatial_correction_proposed'
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: 'gis',
            event: $event,
            subject: $correction,
            properties: [
                'damage_report_id' => $damageReport->id,
            ],
        );
    }
    
    /**
     * Log a complaint escalation event.
     */
    public static function logComplaintEscalation(
        Model $complaint,
        int $fromLevel,
        int $toLevel,
        string $reason
    ): \Spatie\Activitylog\Models\Activity {
        return static::log(
            logName: 'complaint',
            event: 'complaint_escalated',
            subject: $complaint,
            properties: [
                'from_level' => $fromLevel,
                'to_level' => $toLevel,
            ],
            reason: $reason,
        );
    }
}
