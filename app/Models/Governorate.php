<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    protected $table = 'governorates';
    public $incrementing = true;


    protected $fillable = ['name', 'latitude', 'longitude'];

    public function municipalities()
    {
        return $this->hasMany(Municipality::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'governorate_user');
    }
}
