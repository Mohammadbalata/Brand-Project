<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Panel;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasRoles,
        HasFactory,
        Notifiable;

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active ?? true;
    }
    /** @use HasFactory<\Database\Factories\UserFactory> */

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    protected $appends = [
        'roles_string',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getIsSuperAdminAttribute(): bool
    {
        return $this->roles->contains('name', 'super_admin') ||
            $this->roles->contains('name', 'مشرف النظام');
    }

    public function getIsFieldTeamMemberAttribute(): bool
    {
        return $this->roles->contains('name', 'field_team_member') ||
            $this->roles->contains('name', 'عضو فريق ميداني');
    }

    public function getIsGeneralSupervisorAttribute(): bool
    {
        return $this->roles->contains('name', 'general_supervisor') ||
            $this->roles->contains('name', 'مشرف عام');
    }

    public function getIsDistrictSupervisorAttribute(): bool
    {
        return $this->roles->contains('name', 'district_supervisor') ||
            $this->roles->contains('name', 'مشرف منطقة');
    }

    public function getIsGisReviewerAttribute(): bool
    {
        return $this->roles->contains('name', 'gis_reviewer') ||
            $this->roles->contains('name', 'مقيّم نظم المعلومات الجغرافية');
    }

    // app/Models/User.php
    public function getRolesStringAttribute(): string
    {
        return $this->roles?->pluck('name')->join(', ') ?? '-';
    }

    public function fieldTeamMember()
    {
        return $this->hasOne(FieldTeamMember::class);
    }


    public function fieldTeam()
    {
        return $this->hasOneThrough(
            FieldTeam::class,
            FieldTeamMember::class,
            'user_id',        // FK في field_team_members
            'id',             // PK في field_teams
            'id',             // PK في users
            'field_team_id'   // FK في field_team_members
        );
    }
    // Relations
    public function neighborhoods()
    {
        return $this->belongsToMany(Neighborhood::class, 'neighborhood_user');
    }

    public function fieldTasks()
    {
        return $this->hasManyThrough(
            FieldTask::class,
            FieldTeamMember::class,
            'user_id',          // Foreign key on field_team_members table...
            'assigned_team_id', // Foreign key on field_tasks table...
            'id',               // Local key on users table...
            'field_team_id'     // Local key on field_team_members table...
        );
    }
}
