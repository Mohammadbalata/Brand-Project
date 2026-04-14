<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Models\Citizen;
use App\Services\OtpService;
use App\Services\SMSService;
use Illuminate\Http\Request;

class VerifyPhoneController extends Controller
{
    protected $smsService;
    protected $otpService;

    public function __construct(SMSService $smsService, OtpService $otpService)
    {
        $this->smsService = $smsService;
        $this->otpService = $otpService;
    }

    protected function formatPhone($phone)
    {
        return '970' . ltrim($phone, '0');
    }

    public function verifyPhone(Request $request)
    {
        $request->validate([
            'national_id' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        $citizen = Citizen::where('national_id', $request->national_id)->first();

        if (!$citizen) {
            return errorResponse(__('app.api.messages.citizen_not_found'), 404);
        }

        $existingCitizenWithPhone = Citizen::where('phone_number', $request->phone_number)
            ->where('national_id', '!=', $request->national_id)
            ->first();

        if ($existingCitizenWithPhone) {
            return errorResponse(
                __('app.api.messages.phone_number_already_registered'),
                409
            );
        }

        if ($citizen->phone_verified_at !== null && $citizen->phone_number === $request->phone_number) {
            return errorResponse(
                __('app.api.messages.phone_number_already_verified'),
                400
            );
        }

        $phone = $this->formatPhone($request->phone_number);

        $otp = $this->otpService->generate($phone);

        $this->smsService->sendOtp($phone, $otp->code);

        return successResponse(
            __('app.api.messages.verify_phone_code_sent'),
            [],
            200
        );
    }



    public function verifyPhoneCode(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
            'otp' => 'required|string',
        ]);

        $citizen = Citizen::where('phone_number', $request->phone_number)->first();

        if (!$citizen) {
            return errorResponse(
                __('app.api.messages.citizen_not_found'),
                404
            );
        }

        $phone = $this->formatPhone($request->phone_number);

        if (!$this->otpService->verify($phone, $request->otp)) {
            return errorResponse(
                __('app.api.messages.invalid_phone_verification_code'),
                400
            );
        }

        $citizen->save();

        return successResponse(
            __('app.api.messages.phone_verified_successfully'),
            [],
            200
        );
    }
}
