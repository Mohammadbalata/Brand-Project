<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Services\CitizenVerificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CitizenVerificationController extends Controller
{
    protected $verificationService;

    public function __construct(CitizenVerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    /**
     * Verify national ID and get security questions
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyNationalId(Request $request): JsonResponse
    {
        $request->validate([
            'national_id' => 'required|string|max:50',
        ]);

        return $this->verificationService->verifyNationalId($request->national_id);
    }

    /**
     * Verify security questions answers
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verifySecurityQuestions(Request $request): JsonResponse
    {
        $request->validate([
            'national_id' => 'required|string|max:50',
            'answers' => 'required|array',
            'answers.*' => 'required|string',
        ]);

        return $this->verificationService->verifySecurityQuestions(
            $request->national_id,
            $request->answers
        );
    }
}
