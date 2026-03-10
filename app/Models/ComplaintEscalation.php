<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintEscalation extends Model
{
    protected $table = 'complaint_escalations';

    protected $fillable = [
        'complaint_id',
        'from_level',
        'to_level',
        'from_user_id',
        'to_user_id',
        'reason',
        'escalated_at',
    ];

    protected $casts = [
        'escalated_at' => 'datetime',
    ];



    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
