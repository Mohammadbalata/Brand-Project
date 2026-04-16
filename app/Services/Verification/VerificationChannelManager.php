<?php

namespace App\Services\Verification;

use App\Enums\VerificationChannels;
use App\Services\Verification\Channels\EmailVerificationChannel;
use App\Services\Verification\Channels\SmsVerificationChannel;
use App\Services\Verification\Channels\WhatsAppVerificationChannel;

class VerificationChannelManager
{
    public function channel(string $type)
    {
        return match ($type) {
            VerificationChannels::email->value => app(EmailVerificationChannel::class),
            VerificationChannels::sms->value  => app(SmsVerificationChannel::class),
            // VerificationChannels::whatsapp->value  => app(WhatsAppVerificationChannel::class),
            default => throw new \Exception("Unsupported channel"),
        };
    }
}
