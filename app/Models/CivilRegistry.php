<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CivilRegistry extends Model
{
    use HasFactory;

    protected $table = 'civil_registry';

    // Make all fields mass assignable (or you can whitelist specific columns)
    protected $guarded = [];

    // Optional: if you want dates auto-casted
    protected $dates = [
        'birth_date',
        'death_date',
        'created_at',
        'updated_at',
    ];
    /**
     * Get the head of family
     */
    public function headOfFamily()
    {
        return $this->belongsTo(CivilRegistry::class, 'head_of_family_id', 'national_id');
    }

    /**
     * Get all family members
     */
    public function familyMembers()
    {
        return $this->hasMany(CivilRegistry::class, 'head_of_family_id', 'head_of_family_id');
    }

    /**
     * Get father
     */
    public function father()
    {
        return $this->belongsTo(CivilRegistry::class, 'father_national_id', 'national_id');
    }

    /**
     * Get mother
     */
    public function mother()
    {
        return $this->belongsTo(CivilRegistry::class, 'mother_national_id', 'national_id');
    }

    /**
     * Get children
     */
    public function children()
    {
        return $this->hasMany(CivilRegistry::class, 'father_national_id', 'national_id')
            ->orWhere('mother_national_id', $this->national_id);
    }
}
