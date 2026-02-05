<?php

namespace App\Models;

use App\Enums\FieldTaskPriority;
use App\Enums\FieldTaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use App\Traits\Auditable;

class FieldTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        'assigned_team_id',
        'activated_by',
        'priority',
        'sla_hours',
        'status',
        'activation_reason',
    ];

    protected $casts = [
        'priority' => FieldTaskPriority::class,
        'status' => FieldTaskStatus::class,
    ];

    // البلاغ المرتبط
    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    // الفريق المكلف
    public function fieldTeam()
    {
        return $this->belongsTo(FieldTeam::class);
    }

    // من فعل المهمة
    public function activatedBy()
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    // التقارير الناتجة عن المهمة
    public function reports()
    {
        return $this->hasMany(FieldReport::class);
    }
}
