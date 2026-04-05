<?php

namespace App\Services;

use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function sendResetPasswordMail($email, $resetUrl)
    {
        Mail::to($email)->queue(new ResetPasswordMail($resetUrl));
    }
}