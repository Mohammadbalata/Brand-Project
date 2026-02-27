<?php

namespace App\Models;

use App\Enums\FieldTaskPriority;
use App\Enums\FieldTaskStatus;
use App\Enums\FieldTeamRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldTask extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'damage_report_id',
        'assigned_team_id',
        'activated_by',
        'priority',
        'sla_hours',
        'sla_deadline',
        'status',
        'activation_reason',
        'completed_at',
        'approved_by',
        'sla_violated',
    ];

    protected $casts = [
        'priority' => FieldTaskPriority::class,
        'status' => FieldTaskStatus::class,
        'sla_deadline' => 'datetime',
        'completed_at' => 'datetime',
        'sla_violated' => 'boolean',
    ];

    /**
     * Prevent hard deletion.
     */
    public function forceDelete()
    {
        throw new \RuntimeException('Hard deletion of field tasks is not allowed.');
    }

    // البلاغ المرتبط
    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    // الفريق المكلف
    public function fieldTeam()
    {
        return $this->belongsTo(FieldTeam::class, 'assigned_team_id');
    }

    public function leader()
    {
        return $this->hasOneThrough(
            User::class,
            FieldTeamMember::class,
            'field_team_id', // FK in field_team_members pointing to FieldTeam
            'id',            // PK in users
            'assigned_team_id', // Local key in field_tasks pointing to FieldTeam
            'user_id'        // FK in field_team_members pointing to User
        )->where('role', FieldTeamRole::LEADER);
    }

    // من فعل المهمة
    public function activatedBy()
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    // من وافق
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // التقارير الناتجة عن المهمة
    public function reports()
    {
        return $this->hasMany(FieldTaskReport::class);
    }

    /**
     * Check if SLA is violated.
     */
    public function isSlaViolated(): bool
    {
        if (!$this->sla_deadline) {
            return false;
        }

        return now()->greaterThan($this->sla_deadline) && !in_array($this->status, [
            FieldTaskStatus::COMPLETED,
            FieldTaskStatus::APPROVED,
        ]);
    }

}
