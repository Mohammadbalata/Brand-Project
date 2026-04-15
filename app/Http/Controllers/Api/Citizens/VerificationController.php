<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Http\Requests\Verification\VerificationRequest;
use App\Http\Requests\Verification\VerifyCodeRequest;
use App\Models\Citizen;
use App\Services\Verification\VerificationService;

class VerificationController extends Controller
{
    public function __construct(
        protected VerificationService $verificationService,
    ) {}

    public function sendCode(VerificationRequest $request)
    {
        $citizen = Citizen::where('national_id', $request->national_id)->first();

        if (!$citizen) {
            return errorResponse(__('app.api.messages.citizen_not_found'), 404);
        }

        $this->verificationService->send($request->type, $request->national_id, $request->target);

        return successResponse(
            __('app.api.messages.verification_code_sent'),
            [],
            200
        );
    }



    public function verifyCode(VerifyCodeRequest  $request)
    {
        $citizen = Citizen::where('national_id', $request->national_id)->first();

        if (!$citizen) {
            return errorResponse(
                __('app.api.messages.citizen_not_found'),
                404
            );
        }

        if (!$this->verificationService->verify($request->type, $request->target, $request->code)) {
            return errorResponse(
                __('app.api.messages.invalid_verification_code'),
                400
            );
        }

        return successResponse(
            __('app.api.messages.verification_code_verified'),
            [],
            200
        );
    }
}
