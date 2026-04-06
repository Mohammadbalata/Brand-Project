<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Models\Citizen;
use App\Services\MailService;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    protected $mailService;

    public function __construct(MailService $mailService)
    {
        $this->mailService = $mailService;
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'national_id' => 'required|string',
            'email' => 'required|email|unique:citizens,email',
        ]);

        $citizen = Citizen::where('national_id', $request->national_id)->first();

        if (!$citizen) {
            return errorResponse(
                __('app.api.messages.citizen_not_found'),
            404);
        }

        $code = rand(100000, 999999);
        $citizen->email_verification_code = $code;
        $citizen->email_verification_expires_at = now()->addMinutes(10);
        $citizen->email = $request->email;
        $citizen->save();

        $this->mailService->sendVerifyEmailCodeMail($citizen->email, $code);

        return successResponse(
            __('app.api.messages.verify_email_code_sent'),
            [],
            200
        );
    }

    public function verifyEmailCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string',
        ]);

        $citizen = Citizen::where('email', $request->email)->first();

        if (!$citizen) {
            return errorResponse(
                __('app.api.messages.citizen_not_found'),
            404);
        }

        if ($citizen->email_verification_expires_at < now()) {
            return errorResponse(
                __('app.api.messages.email_verification_code_expired'),
            400);
        }

        if ($citizen->email_verification_code != $request->code) {
            return errorResponse(
                __('app.api.messages.invalid_email_verification_code'),
            400);
        }


        $citizen->email_verified_at = now();
        $citizen->email_verification_code = null;
        $citizen->email_verification_expires_at = null;
        $citizen->save();

        return successResponse(
            __('app.api.messages.email_verified_successfully'),
            [],
            200
        );
    }
}
