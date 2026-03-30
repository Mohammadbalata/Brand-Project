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
        'neighborhood_id',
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
}
