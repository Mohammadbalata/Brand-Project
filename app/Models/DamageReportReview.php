<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DamageReportReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        'field_name',
        'is_checked',
        'note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'is_checked' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Belongs to Damage Report
    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    // Reviewer (User who verified)
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
