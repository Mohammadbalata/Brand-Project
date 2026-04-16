<?php

namespace App\Services\Verification;

use App\Models\VerificationCode;
use App\Repositories\CitizenRepository;

class VerificationService
{
    public function __construct(
        protected VerificationChannelManager $manager,
        protected CitizenRepository $citizenRepository
    ) {}

    public function send(string $national_id, string $type, string $target): void
    {
        $code = rand(100000, 999999);

        VerificationCode::create([
            'type' => $type,
            'target' => $target,
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->manager->channel($type)->send($target, $code);
        $this->manager->channel($type)->saveTarget($national_id, $target);
    }

    public function verify(string $type, string $target, string $code): bool
    {
        $record = VerificationCode::where([
            'type' => $type,
            'target' => $target,
        ])->latest()->first();

        if (!$record) return false;

        if ($record->expires_at < now()) return false;

        if ($record->attempts >= 5) return false;

        if ($record->code !== $code) {
            $record->increment('attempts');
            return false;
        }

        $this->manager->channel($type)->markAsVerified($target);

        $record->delete();

        return true;
    }
}
