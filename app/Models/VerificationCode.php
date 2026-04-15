<?php

namespace App\Models;

use App\Enums\VerificationChannels;
use Illuminate\Database\Eloquent\Model;

class VerificationCode extends Model
{
    protected $table = 'verification_codes';
    protected $fillable = [
        'type',
        'target',
        'code',
        'attempts',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'type' => VerificationChannels::class,
    ];
}
