<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
    protected $table = 'neighborhoods';
    public $incrementing = true;


    protected $fillable = ['name'];

    public function damageReports()
    {
        return $this->hasMany(DamageReport::class);
    }
}
