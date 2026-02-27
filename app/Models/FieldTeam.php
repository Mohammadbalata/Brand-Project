<?php

namespace App\Models;

use App\Enums\FieldTeamRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldTeam extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'neighborhood_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function members()
    {
        return $this->hasMany(FieldTeamMember::class);
    }

    public function users()
    {
        return $this->hasManyThrough(
            User::class,
            FieldTeamMember::class,
            'field_team_id', // FK في field_team_members
            'id',            // PK في users
            'id',            // PK في field_teams
            'user_id'        // FK في field_team_members
        );
    }

    public function leader()
    {
        return $this->hasOneThrough(
            User::class,
            FieldTeamMember::class,
            'field_team_id', // FK في field_team_members
            'id',            // PK في users
            'id',            // PK في field_teams
            'user_id'        // FK في field_team_members
        )->where('role', FieldTeamRole::LEADER);
    }

    // المهام المخصصة للفريق
    public function tasks()
    {
        return $this->hasMany(FieldTask::class, 'assigned_team_id');
    }
}
