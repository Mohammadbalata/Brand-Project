<?php

namespace App\Enums;

enum VerificationChannels: string
{
    case email = 'email';
    case sms = 'sms';
    case whatsapp = 'whatsapp';

}
