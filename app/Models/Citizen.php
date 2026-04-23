<?php

namespace App\Models;

use App\Enums\CitizenStatus;
use App\Enums\CitizenVerificationStatus;
use App\Enums\GenderStatus;
use App\Enums\MaritalStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Needed for Sanctum login
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;

class Citizen extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'citizens';
    protected $appends = ['avatar_url'];


    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'national_id',
        'full_name',
        'avatar',
        'phone_number',
        'email',
        'whatsapp_number',
        'alternate_phone_number',
        'password',
        'mother_name',
        'family_members_number',
        'place_of_birth',
        'country',
        'date_of_birth',
        'gender',
        'marital_status',
        'status',
        'verification_status',
        'accommodation_place',
        'governorate_id',
        'municipality_id',
        'neighborhood_id',
        'landmark_id',
        'latitude',
        'longitude',
        'address',
        'email_verified_at',
        'phone_verified_at',
        'whatsapp_verified_at',
    ];

    /**
     * The attributes that should be hidden for arrays.
     */
    protected $hidden = [
        'password',
        'reset_token',
        'reset_token_expiry',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'current_location' => 'array',
        'date_of_birth' => 'date:Y-m-d',
        'marital_status' => MaritalStatus::class,
        'status' => CitizenStatus::class,
        'gender' => GenderStatus::class,
        'verification_status' => CitizenVerificationStatus::class,
    ];



    /**
     * Automatically hash password when setting it.
     */
    // public function setPasswordAttribute($value)
    // {
    //     if ($value) {
    //         $this->attributes['password'] = Hash::make($value);
    //     }
    // }

    public function getAvatarUrlAttribute()
    {
        if (!$this->avatar) {
            return null;
        }

        return Storage::url($this->avatar);
    }

    // ── Scopes ──

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->is_super_admin) {
            return $query;
        }

        $neighborhoodIds = $user->getAssignedNeighborhoodIds();

        if ($neighborhoodIds->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('neighborhood_id', $neighborhoodIds);
    }

    /**
     * Relations
     */
    public function damageReports()
    {
        return $this->hasMany(DamageReport::class, 'citizen_id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function landmark()
    {
        return $this->belongsTo(Landmark::class);
    }

    /**
     * Get the civil registry record for this citizen
     */
    public function civilRegistry()
    {
        return $this->belongsTo(CivilRegistry::class, 'national_id', 'national_id');
    }

    public function isPhoneVerified()
    {
        return $this->phone_verified_at !== null;
    }

    public function isEmailVerified()
    {
        return $this->email_verified_at !== null;
    }

    public function isWhatsappVerified()
    {
        return $this->whatsapp_verified_at !== null;
    }
}
