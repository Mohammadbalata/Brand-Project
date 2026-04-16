<?php

namespace App\Services\Verification\Channels;

use App\Repositories\CitizenRepository;
use App\Services\SMS\SmSService;
use App\Services\Verification\Contracts\VerificationChannelInterface;

class SmsVerificationChannel implements VerificationChannelInterface
{
    public function __construct(
        protected SmSService $smsService,
        protected CitizenRepository $citizenRepository
    ) {}

    public function send(string $target, string $code): void
    {
        $this->smsService->sendVerifyPhoneCode($target, $code);
    }

    public function saveTarget(string $national_id, string $target): void
    {
        $citizen = $this->citizenRepository->findByNationalId($national_id);
        if (!$citizen) {
            return;
        }
        if ($citizen->isPhoneVerified()) {
            return;
        }
        $citizen->update([
            'phone_number' => $target,
        ]);
    }

    public function markAsVerified(string $target): void
    {
        $citizen = $this->citizenRepository->findByPhoneNumber($target);

        if (!$citizen) {
            return;
        }

        $citizen->update([
            'phone_verified_at' => now(),
        ]);
    }

    public function isVerifiedByTarget(string $national_id): bool
    {
        $citizen = $this->citizenRepository->findByNationalId($national_id);

        return $citizen && $citizen->isPhoneVerified();
    }
}
