<?php

namespace App\Models;

use App\Enums\GisFlagType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GisFlag extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        'flagged_by',
        'flag_type',
        'comment',
        'confidence_score',
    ];

    protected $casts = [
        'flag_type' => GisFlagType::class,
        'confidence_score' => 'decimal:2',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function flaggedBy()
    {
        return $this->belongsTo(User::class, 'flagged_by');
    }
}
