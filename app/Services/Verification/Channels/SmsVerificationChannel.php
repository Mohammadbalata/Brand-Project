<?php

namespace App\Services\Verification\Channels;

use App\Models\Citizen;
use App\Services\SMS\SmSService;
use App\Services\Verification\Contracts\VerificationChannelInterface;

class SmsVerificationChannel implements VerificationChannelInterface
{
    public function __construct(
        protected SmSService $smsService
    ) {}

    public function send(string $target, string $code): void
    {
        $this->smsService->sendVerifyPhoneCode($target, $code);
    }

    public function saveTarget(string $national_id, string $target): void
    {
        $citizen = Citizen::where('national_id', $national_id)->first();
        if (!$citizen) {
            return;
        }
        $citizen->update([
            'phone_number' => $target,
        ]);
    }

    public function markAsVerified(string $target): void
    {
        $citizen = Citizen::where('phone_number', $target)->first();

        if (!$citizen) {
            return;
        }

        $citizen->update([
            'phone_verified_at' => now(),
        ]);
    }
}
