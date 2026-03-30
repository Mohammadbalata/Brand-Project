<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageReportNote extends Model
{
    protected $fillable = ['note', 'user_id', 'damage_report_id'];

    protected static function booted()
    {
        static::creating(function ($note) {
            $note->user_id = authPanelUser()->id;
        });
    }

    public function report()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(DamageReportNoteReply::class, 'note_id');
    }

    public function getRepliesCountAttribute()
    {
        return $this->replies()->count();
    }
}
