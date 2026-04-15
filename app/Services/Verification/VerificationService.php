<?php

namespace App\Services\Verification;

use App\Enums\VerificationChannels;
use App\Models\VerificationCode;


class VerificationService
{
    public function __construct(
        protected VerificationChannelManager $manager
    ) {}

    public function send(VerificationChannels $type, string $target): void
    {
        $code = rand(100000, 999999);

        VerificationCode::create([
            'type' => $type,
            'target' => $target,
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->manager->channel($type)->send($target, $code);
    }

    public function verify(VerificationChannels $type, string $target, string $code): bool
    {
        $record = VerificationCode::where([
            'type' => $type,
            'target' => $target,
            'code' => $code
        ])->first();

        if (!$record) return false;

        if ($record->expires_at < now()) return false;

        if ($record->attempts >= 5) return false;

        if ($record->code != $code) {
            $record->increment('attempts');
            return false;
        }

        $this->manager->channel($type)->markAsVerified($target);

        $record->delete();

        return true;
    }
}
