<?php

namespace App\Enums;

enum VerificationChannels: string
{
    case email = 'email';
    case sms = 'sms';
    case whatsapp = 'whatsapp';


    public static function toArray(): array
    {
        return [
            self::email->value,
            self::sms->value,
            self::whatsapp->value,
        ];
    }

    public static function getImplodedArray(): string
    {
        return implode(',', self::toArray());
    }
}
