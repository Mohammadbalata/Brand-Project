<?php

namespace App\Services\Verification\Channels;

use App\Models\Citizen;
use App\Services\MailService;
use App\Services\Verification\Contracts\VerificationChannelInterface;

class EmailVerificationChannel implements VerificationChannelInterface
{

    public function __construct(
        protected MailService $mailService
    ) {}

    public function send(string $target, string $code): void
    {
        $this->mailService->sendVerifyEmailCodeMail($target, $code);
    }

    public function saveTarget(string $national_id, string $target): void
    {
        $citizen = Citizen::where('national_id', $national_id)->first();
        if (!$citizen) {
            return;
        }
        $citizen->update([
            'email' => $target,
        ]);
    }

    public function markAsVerified(string $target): void
    {
        $citizen = Citizen::where('email', $target)->first();

        if (!$citizen) {
            return;
        }

        $citizen->update([
            'email_verified_at' => now(),
        ]);
    }
}
