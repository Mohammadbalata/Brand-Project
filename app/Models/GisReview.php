<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GisReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        'reviewed_by',
        'issue_type',
        'suggested_location',
        'notes',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
