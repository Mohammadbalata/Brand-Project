<?php

namespace App\Services\Verification\Contracts;

interface VerificationChannelInterface
{
    public function send(string $target, string $code): void;

    public function saveTarget(string $national_id, string $target): void;

    public function markAsVerified(string $target): void;

    public function isVerifiedByTarget(string $national_id): bool;
}
