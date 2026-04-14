<?php

namespace App\Services\SMS;

use App\Models\Citizen;
use App\Models\Otp;

class OtpService
{
    public function generate($phone)
    {
        $code = rand(100000, 999999);

        return Otp::updateOrCreate(
            ['phone_number' => $phone],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0
            ]
        );
    }

    public function verify($phone, $code)
    {
        $otp = Otp::where('phone_number', $phone)->first();

        if (!$otp) return false;

        if ($otp->expires_at < now()) return false;

        if ($otp->attempts >= 5) return false;

        if ($otp->code != $code) {
            $otp->increment('attempts');
            return false;
        }

        $citizen = Citizen::where('phone_number', $phone)->first();

        if (!$citizen) return false;

        $citizen->update([
            'phone_verified_at' => now(),
        ]);

        $otp->delete();
        return true;
    }
}
