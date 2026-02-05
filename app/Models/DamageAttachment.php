<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DamageAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'damage_report_id',
        'file_path',
        'file_url',
        'file_type',
        'category',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class);
    }
}
