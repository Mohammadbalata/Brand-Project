<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CivilRegistry extends Model
{
    use HasFactory;

    protected $table = 'civil_registry';

    /**
     * Only whitelist the columns that should be mass-assignable.
     * Avoids mass-assignment vulnerabilities from $guarded = [].
     */
    protected $fillable = [
        'national_id',
        'first_name',
        'last_name',
        'father_national_id',
        'mother_national_id',
        'head_of_family_id',
        'gender',
        'relationship',
        'birth_date',
        'death_date',
    ];

    /**
     * Cast date columns properly (replaces deprecated $dates property).
     */
    protected $casts = [
        'birth_date' => 'date',
        'death_date' => 'date',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    /**
     * Get the head of family record.
     */
    public function headOfFamily(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CivilRegistry::class, 'head_of_family_id', 'national_id');
    }

    /**
     * Get all family members sharing the same head_of_family_id.
     */
    public function familyMembers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CivilRegistry::class, 'head_of_family_id', 'head_of_family_id');
    }

    /**
     * Get father record.
     */
    public function father(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CivilRegistry::class, 'father_national_id', 'national_id');
    }

    /**
     * Get mother record.
     */
    public function mother(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CivilRegistry::class, 'mother_national_id', 'national_id');
    }

    /**
     * Get children where this person is the FATHER.
     * NOTE: Previously combined with orWhere() which is a bug — orWhere escapes
     * the hasMany scope and returns wrong results. Use childrenAsMother() separately.
     */
    public function children(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CivilRegistry::class, 'father_national_id', 'national_id');
    }

    /**
     * Get children where this person is the MOTHER.
     */
    public function childrenAsMother(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CivilRegistry::class, 'mother_national_id', 'national_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope to select only the columns needed for verification queries.
     * Avoid fetching heavy/unused columns from large civil_registry rows.
     */
    public function scopeForVerification($query)
    {
        return $query->select([
            'id',
            'national_id',
            'first_name',
            'father_name',
            'grandfather_name',
            'last_name',
            'birth_date',
            'gender',
            'relationship',
            'father_national_id',
            'mother_national_id',
            'head_of_family_id',
        ]);
    }
}
