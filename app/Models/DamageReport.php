<?php

namespace App\Models;

use App\Enums\DamageReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class DamageReport extends Model
{
    use LogsActivity,
        SoftDeletes;

    protected $table = 'damage_reports';


    protected $fillable = [
        'citizen_id',
        'neighborhood_id',
        'latitude',
        'longitude',
        'address',
        'landmark',
        'description',
        'status',
        'initial_damage_level',
        'damage_details',
        'reject_reason',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'damage_details' => 'array',
        'status' => DamageReportStatus::class,
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'status',
                'description',
                'damage_details',
                'neighborhood_id',
                'initial_damage_level',
                'reject_reason',
            ])
            ->logOnlyDirty()
            ->useLogName('damage_report')
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function (string $eventName) {
                return "Damage report was {$eventName}";
            });
    }



    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->report_code)) {
                $model->report_code = self::generateReportCode();
            }
        });
    }




    /* =====================
     | Relationships
     ===================== */

    public function citizen()
    {
        return $this->belongsTo(Citizen::class);
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function notes()
    {
        return $this->hasMany(DamageReportNote::class);
    }

    public function fieldTask()
    {
        return $this->hasOne(FieldTask::class);
    }

    public function damageAttachments()
    {
        return $this->hasMany(DamageAttachment::class);
    }

    public function gisReviews()
    {
        return $this->hasMany(GisReview::class);
    }

    public function reviews()
    {
        return $this->hasMany(DamageReportReview::class);
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }

    public function gisFlags()
    {
        return $this->hasMany(GisFlag::class);
    }

    public function spatialCorrectionRequests()
    {
        return $this->hasMany(SpatialCorrectionRequest::class);
    }

    /**
     * Prevent hard deletion.
     */
    public function forceDelete()
    {
        throw new \RuntimeException('Hard deletion of damage reports is not allowed.');
    }


    public static function generateReportCode(): string
    {
        $year = now()->year;

        // Time-based unique part
        $timePart = base_convert((int) (microtime(true) * 10000), 10, 36); // microtime for more precision
        $randomPart = substr(base_convert(rand(0, 1679615), 10, 36), 0, 2); // 2 chars random to reduce collisions

        $uniqueCode = strtoupper(substr($timePart . $randomPart, 0, 6)); // make exactly 6 chars

        return "GAZA-{$year}-{$uniqueCode}";
    }
}
