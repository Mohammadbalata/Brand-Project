<?php

namespace App\Models;

use App\Enums\DamageReportStatus;
use App\Enums\DamageReportProcessStage;
use App\Enums\InitialDamageLevel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Activity;

class DamageReport extends Model
{
    use SoftDeletes;

    protected $table = 'damage_reports';


    protected $fillable = [
        'citizen_id',
        'neighborhood_id',
        'latitude',
        'longitude',
        'address',
        'landmark_id',
        'municipality_id',
        'governorate_id',
        'description',
        'status',
        'initial_damage_level',
        'damage_details',
        'reject_reason',
        'report_process_stage',
        'postal_code',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'damage_details' => 'array',
        'status' => DamageReportStatus::class,
        'initial_damage_level' => InitialDamageLevel::class,
        'report_process_stage' => DamageReportProcessStage::class,
    ];





    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->report_code)) {
                $model->report_code = self::generateReportCode();
            }
        });
    }




    /* =====================
     | Scopes
     ===================== */

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->is_super_admin) {
            return $query;
        }

        $neighborhoodIds = $user->getAssignedNeighborhoodIds();

        if ($neighborhoodIds->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('neighborhood_id', $neighborhoodIds);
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

    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function landmark()
    {
        return $this->belongsTo(Landmark::class);
    }

    public function notes()
    {
        return $this->hasMany(DamageReportNote::class);
    }

    public function fieldTask()
    {
        return $this->hasMany(FieldTask::class);
    }

    public function damageAttachments()
    {
        return $this->hasMany(DamageAttachment::class);
    }

    public function gisReviews()
    {
        return $this->hasMany(GisReview::class);
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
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


    public function complaints()
    {
        return $this->hasMany(Complaint::class);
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
