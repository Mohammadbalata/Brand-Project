<?php

namespace App\Models;

use App\Enums\SpatialCorrectionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpatialCorrectionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        'proposed_by',
        'old_latitude',
        'old_longitude',
        'new_latitude',
        'new_longitude',
        'status',
        'approved_by',
        'approved_at',
        'reason',
    ];

    protected $casts = [
        'status' => SpatialCorrectionStatus::class,
        'old_latitude' => 'decimal:7',
        'old_longitude' => 'decimal:7',
        'new_latitude' => 'decimal:7',
        'new_longitude' => 'decimal:7',
        'approved_at' => 'datetime',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function proposedBy()
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
