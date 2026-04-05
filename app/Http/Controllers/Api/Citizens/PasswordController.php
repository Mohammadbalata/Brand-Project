<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Models\Citizen;
use App\Services\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    protected $mailService;

    public function __construct(MailService $mailService)
    {
        $this->mailService = $mailService;
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $citizen = Citizen::where('email', $request->email)->first();

        if (!$citizen) {
            return errorResponse([
                'message' => __('app.api.messages.citizen_not_found'),
            ], 404);
        }

        $token = Str::random(60);
        $citizen->password_reset_token = $token;
        $citizen->password_reset_expires_at = now()->addMinutes(30);
        $citizen->save();

        $resetUrl = frontendUrl('reset-password?token=' . $token);

        $this->mailService->sendResetPasswordMail($citizen->email, $resetUrl);

        return successResponse(
            __('app.api.messages.reset_password_email_sent'),
            [],
            200
        );
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);


        $citizen = Citizen::where('password_reset_token', $request->token)
            ->where('password_reset_expires_at', '>', now())
            ->first();

        if (!$citizen) {
            return errorResponse(
                __('app.api.messages.invalid_or_expired_token'),
                400
            );
        }

        $citizen->password = Hash::make($request->password);
        $citizen->password_reset_token = null;
        $citizen->password_reset_expires_at = null;
        $citizen->save();

        return successResponse(
            __('app.api.messages.password_reset_successful'),
            [],
            200
        );
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $citizen = authUser();

        if (!$citizen) {
            return errorResponse(
                __('app.api.messages.citizen_not_found'),
                404
            );
        }

        if (!Hash::check($request->current_password, $citizen->password)) {
            return errorResponse(
                __('app.api.messages.invalid_current_password'),
                400
            );
        }

        $citizen->password = Hash::make($request->password);
        $citizen->save();

        return successResponse(
            __('app.api.messages.password_changed_successfully'),
            [],
            200
        );
    }
}