<?php

namespace App\Models;

use App\Enums\RecommendationTypes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        'user_id',
        'type',
        'notes',
        'is_approved',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'type' => RecommendationTypes::class,
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
