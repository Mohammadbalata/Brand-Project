<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Landmark extends Model
{
    protected $table = 'landmarks';
    public $incrementing = true;


    protected $fillable = ['name', 'neighborhood_id', 'latitude', 'longitude'];

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }
}
