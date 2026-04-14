<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    protected $table = 'municipalities';
    public $incrementing = true;


    protected $fillable = ['name', 'governorate_id', 'latitude', 'longitude'];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function neighborhoods()
    {
        return $this->hasMany(Neighborhood::class);
    }
}
