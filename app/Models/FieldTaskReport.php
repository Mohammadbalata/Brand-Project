<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldTaskReport extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'damage_report_id',
        'field_team_id',
        'field_task_id',
        'submitted_by',
        'arrived_at',
        'left_at',
        'actual_latitude',
        'actual_longitude',
        'result',
        'final_damage_level',
        'recommendations',
        'is_locked',
        'photos',
        'gps_confirmed_latitude',
        'gps_confirmed_longitude',
    ];

    protected $casts = [
        'arrived_at' => 'datetime',
        'left_at' => 'datetime',
        'result' => \App\Enums\FieldVerificationResult::class,
        'is_locked' => 'boolean',
        'photos' => 'array',
        'actual_latitude' => 'decimal:7',
        'actual_longitude' => 'decimal:7',
        'gps_confirmed_latitude' => 'decimal:7',
        'gps_confirmed_longitude' => 'decimal:7',
    ];

    /**
     * Prevent edits when locked.
     */
    public function save(array $options = [])
    {
        if ($this->exists && $this->getOriginal('is_locked')) {
            throw new \RuntimeException('This field report is locked and cannot be modified.');
        }

        return parent::save($options);
    }

    /**
     * Prevent hard deletion.
     */
    public function forceDelete()
    {
        throw new \RuntimeException('Hard deletion of field reports is not allowed.');
    }

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function fieldTeam()
    {
        return $this->belongsTo(FieldTeam::class);
    }

    public function fieldTask()
    {
        return $this->belongsTo(FieldTask::class);
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function leader()
    {
        return $this->hasOneThrough(
            User::class,
            FieldTeamMember::class,
            'field_team_id',
            'id',
            'field_team_id',
            'user_id'
        )->where('role', \App\Enums\FieldTeamRole::LEADER);
    }
}



// now i want u to make the next task 
// after a field task activated the team leader can submit the field task report for it but i want its status to stay pending until all the team approve it and handle all the cases like just the team members can approve the field task report