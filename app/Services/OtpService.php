<?php

namespace App\Services;

use App\Models\Otp;

class OtpService
{
    public function generate($phone)
    {
        $code = rand(100000, 999999);

        return Otp::updateOrCreate(
            ['phone' => $phone],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0
            ]
        );
    }

    public function verify($phone, $code)
    {
        $otp = Otp::where('phone', $phone)->first();

        if (!$otp) return false;

        if ($otp->expires_at < now()) return false;

        if ($otp->attempts >= 5) return false;

        if ($otp->code != $code) {
            $otp->increment('attempts');
            return false;
        }

        $otp->delete();
        return true;
    }
}