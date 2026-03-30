<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageReportNoteReply extends Model
{
    protected $fillable = [
        'note_id',
        'content',
        'citizen_id',
    ];

    public function note()
    {
        return $this->belongsTo(DamageReportNote::class, 'note_id');
    }

    public function citizen()
    {
        return $this->belongsTo(Citizen::class, 'citizen_id');
    }
}
