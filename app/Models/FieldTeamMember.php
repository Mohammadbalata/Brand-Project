<?php

namespace App\Models;

use App\Enums\FieldTeamRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldTeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_team_id',
        'user_id',
        'role', // member, leader
    ];

    protected $casts = [
       'role' => FieldTeamRole::class 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isLeader()
    {
        return $this->role === FieldTeamRole::LEADER;
    }

    public function fieldTeam()
    {
        return $this->belongsTo(FieldTeam::class);
    }
}
