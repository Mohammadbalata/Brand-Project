<?php

namespace App\Models;

use App\Enums\DamageReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DamageReport extends Model
{
    use SoftDeletes;

    protected $table = 'damage_reports';


    // export class AddCurrentLocationDto {
    //   @IsOptional()
    //   @IsNumberString()
    //   latitude?: string;

    //   @IsOptional()
    //   @IsNumberString()
    //   longitude?: string;

    //   @IsOptional()
    //   @IsString()
    //   address?: string;

    //   @IsOptional()
    //   @IsString()
    //   landmark?: string;

    //   @IsOptional()
    //   @IsString()
    //   street?: string;

    //   @IsOptional()
    //   @IsString()
    //   house_number?: string;

    //   @IsNotEmpty()
    //   @IsString()
    //   neighborhood?: string;
    // }


    // protected $keyType = 'string';
    // public $incrementing = false;




    protected $fillable = [
        'citizen_id',
        'neighborhood_id',
        'latitude',
        'longitude',
        'address',
        'landmark',
        'description',
        'status',
        'initial_damage_level',
        'damage_details',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'damage_details' => 'array',
        'status' => DamageReportStatus::class
    ];





    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->report_code)) {
                $model->report_code = self::generateReportCode();
            }
        });
    }




    /* =====================
     | Relationships
     ===================== */

    public function citizen()
    {
        return $this->belongsTo(Citizen::class);
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function notes()
    {
        return $this->hasMany(DamageReportNote::class);
    }



    public static function generateReportCode(): string
    {
        $year = now()->year;

        // Time-based unique part
        $timePart = base_convert((int) (microtime(true) * 10000), 10, 36); // microtime for more precision
        $randomPart = substr(base_convert(rand(0, 1679615), 10, 36), 0, 2); // 2 chars random to reduce collisions

        $uniqueCode = strtoupper(substr($timePart . $randomPart, 0, 6)); // make exactly 6 chars

        return "GAZA-{$year}-{$uniqueCode}";
    }
}
