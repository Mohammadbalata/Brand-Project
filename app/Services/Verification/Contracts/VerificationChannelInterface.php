<?php

namespace App\Services\Verification\Contracts;

interface VerificationChannelInterface
{
    public function send(string $target, string $code): void;

    public function markAsVerified(string $target): void;
}