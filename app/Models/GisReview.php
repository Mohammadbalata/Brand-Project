<?php

namespace App\Models;

use App\Enums\IssueType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GisReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        // 'requested_by',
        'reviewed_by',
        'issue_type',
        'suggested_latitude',
        'suggested_longitude',
        'notes',
    ];

    protected $casts = [
        'issue_type' => IssueType::class,
    ];

    // protected static function booted()
    // {
    //     static::creating(function ($note) {
    //         $note->reviewed_by = authPanelUser()->id;
    //     });
    // }



    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
