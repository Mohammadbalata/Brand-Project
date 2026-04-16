<?php

namespace App\Services\Verification\Channels;

use App\Models\Citizen;
use App\Repositories\CitizenRepository;
use App\Services\MailService;
use App\Services\Verification\Contracts\VerificationChannelInterface;

class EmailVerificationChannel implements VerificationChannelInterface
{

    public function __construct(
        protected MailService $mailService,
        protected CitizenRepository $citizenRepository
    ) {}

    public function send(string $target, string $code): void
    {
        $this->mailService->sendVerifyEmailCodeMail($target, $code);
    }

    public function saveTarget(string $national_id, string $target): void
    {
        $citizen = $this->citizenRepository->findByNationalId($national_id);
        if (!$citizen) {
            return;
        }
        $citizen->update([
            'email' => $target,
        ]);
    }

    public function markAsVerified(string $target): void
    {
        $citizen = $this->citizenRepository->findByEmail($target);

        if (!$citizen) {
            return;
        }

        $citizen->update([
            'email_verified_at' => now(),
        ]);
    }

    public function isVerifiedByTarget(string $national_id): bool
    {
        $citizen = $this->citizenRepository->findByNationalId($national_id);

        return $citizen && $citizen->isEmailVerified();
    }
}
