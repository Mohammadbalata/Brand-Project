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

            return response()->json($result, 200);
        } catch (\Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 401);
        } catch (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 403);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ غير متوقع',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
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

            return response()->json($result, 200);
        } catch (\Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 401);
        } catch (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ غير متوقع',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
