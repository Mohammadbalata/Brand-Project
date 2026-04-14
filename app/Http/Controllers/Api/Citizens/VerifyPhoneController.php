<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Models\Citizen;
use App\Services\OtpService;
use App\Services\SmSService;
use Illuminate\Http\Request;

class VerifyPhoneController extends Controller
{
    protected $smsService;
    protected $otpService;

    public function __construct(SmSService $smsService, OtpService $otpService)
    {
        $this->smsService = $smsService;
        $this->otpService = $otpService;
    }

    public function sendCode(Request $request)
    {
        $request->validate([
            'national_id' => 'required|string',
            'phone_number' => 'required|string|unique:citizens,phone_number,' . $request->national_id . ',national_id',
        ]);

        $citizen = Citizen::where('national_id', $request->national_id)->first();

        if (!$citizen) {
            return errorResponse(__('app.api.messages.citizen_not_found'), 404);
        }

        $otp = $this->otpService->generate($request->phone_number);

        $this->smsService->sendOtp($request->phone_number, $otp->code);

        $citizen->update([
            'phone_number' => $request->phone_number,
        ]);

        return successResponse(
            __('app.api.messages.verify_phone_code_sent'),
            [],
            200
        );
    }



    public function verifyCode(Request $request)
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

        if (!$this->otpService->verify($request->phone_number, $request->otp)) {
            return errorResponse(
                __('app.api.messages.invalid_phone_verification_code'),
                400
            );
        }

        return successResponse(
            __('app.api.messages.phone_verified_successfully'),
            [],
            200
        );
    }
}
