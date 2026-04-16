<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Http\Requests\Verification\VerificationRequest;
use App\Http\Requests\Verification\VerifyCodeRequest;
use App\Repositories\CitizenRepository;
use App\Services\Verification\VerificationChannelManager;
use App\Services\Verification\VerificationService;

class VerificationController extends Controller
{
    public function __construct(
        protected VerificationService $verificationService,
        protected VerificationChannelManager $manager,
        protected CitizenRepository $citizenRepository
    ) {}

    public function sendCode(VerificationRequest $request)
    {
        $citizen = $this->citizenRepository->findByNationalId($request->national_id);

        if (!$citizen) {
            return errorResponse(__('app.api.messages.citizen_not_found'), 404);
        }

        $isVerifiedByTarget = $this->manager->channel($request->type)->isVerifiedByTarget($request->national_id);

        if ($isVerifiedByTarget) {
            return errorResponse(__('app.api.messages.already_verified'), 400);
        }

        $this->verificationService->send($request->national_id, $request->type, $request->target);

        return successResponse(
            __('app.api.messages.verification_code_sent'),
            [],
            200
        );
    }



    public function verifyCode(VerifyCodeRequest  $request)
    {
        $citizen = $this->citizenRepository->findByNationalId($request->national_id);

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
