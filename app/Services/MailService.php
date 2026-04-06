<?php

namespace App\Services;

use App\Mail\ResetPasswordMail;
use App\Mail\VerifyEmailCodeMail;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function sendResetPasswordMail($email, $resetUrl)
    {
        Mail::to($email)->queue(new ResetPasswordMail($resetUrl));
    }

    public function sendVerifyEmailCodeMail($email, $code)
    {
        Mail::to($email)->queue(new VerifyEmailCodeMail($code));
    }
}