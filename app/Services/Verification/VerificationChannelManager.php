<?php

namespace App\Services\Verification;

use App\Enums\VerificationChannels;
use App\Services\Verification\Channels\EmailVerificationChannel;
use App\Services\Verification\Channels\SmsVerificationChannel;
use App\Services\Verification\Channels\WhatsAppVerificationChannel;

class VerificationChannelManager
{
    public function channel(VerificationChannels $type)
    {
        return match ($type) {
            VerificationChannels::email => app(EmailVerificationChannel::class),
            VerificationChannels::sms  => app(SmsVerificationChannel::class),
            // VerificationChannels::whatsapp  => app(WhatsAppVerificationChannel::class),
            default => throw new \Exception("Unsupported channel"),
        };
    }
}
