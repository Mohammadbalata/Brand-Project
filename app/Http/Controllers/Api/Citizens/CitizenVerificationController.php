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

        try {
            $result = $this->verificationService->verifyNationalId($request->national_id);

            return jsonResponse(true, 'تم التحقق بنجاح', 200, $result);
        } catch (\Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException $e) {
            return jsonResponse(false, $e->getMessage(), 401);
        } catch (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e) {
            return jsonResponse(false, $e->getMessage(), 403);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            return jsonResponse(false, $e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return jsonResponse(false, 'حدث خطأ غير متوقع', 500);
        }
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

        try {
            $result = $this->verificationService->verifySecurityQuestions(
                $request->national_id,
                $request->answers
            );

            return jsonResponse(true, 'تم التحقق بنجاح', 200, $result);
        } catch (\Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException $e) {
            return jsonResponse(false, $e->getMessage(), 401);
        } catch (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e) {
            return jsonResponse(false, $e->getMessage(), 403);
        } catch (\Exception $e) {
            return jsonResponse(false, 'حدث خطأ غير متوقع', 500);
        }
    }
}
