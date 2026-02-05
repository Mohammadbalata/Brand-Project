<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use App\Traits\Auditable;

class FieldReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_task_id',
        'executed_by',
        'arrived_at',
        'left_at',
        'actual_latitude',
        'actual_longitude',
        'result', // true, partial, false, dangerous
        'final_damage_level',
        'recommendations',
    ];

    public function task()
    {
        return $this->belongsTo(FieldTask::class, 'field_task_id');
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }
}
