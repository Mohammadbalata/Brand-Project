<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldTaskReport extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'damage_report_id',
        'field_team_id',
        'field_task_id',
        'submitted_by',
    ];

    public function damageReport()
    {
        return $this->hasOne(DamageReport::class);
    }
    public function fieldTeam()
    {
        return $this->hasOne(FieldTeam::class);
    }
    public function fieldTask()
    {
        return $this->hasOne(FieldTask::class);
    }
    public function submitedBy()
    {
        return $this->hasOne(User::class);
    }
}
