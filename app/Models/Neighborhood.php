<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
    protected $table = 'neighborhoods';
    public $incrementing = true;


    protected $fillable = ['name', 'municipality_id', 'latitude', 'longitude'];

    public function damageReports()
    {
        return $this->hasMany(DamageReport::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'neighborhood_user');
    }
    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function landmarks()
    {
        return $this->hasMany(Landmark::class);
    }
}
