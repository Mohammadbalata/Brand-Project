<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use App\Http\Requests\Citizen\CompleteCitizenSignupRequest;
use App\Services\Auth\CitizenAuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function __construct(protected CitizenAuthService $authService) {}

    public function citizenLogin(Request $request)
    {

        $request->validate([
            'national_id' => 'required|string',
            'password' => 'required|string',
        ]);

        return $this->authService->citizenLogin($request->national_id, $request->password);
    }

    public function completeCitizenSignup(CompleteCitizenSignupRequest $request)
    {
        return $this->authService->completeCitizenSignup($request);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'national_id' => 'required|string',
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        return $this->authService->citizenChangePassword(
            $request->national_id,
            $request->old_password,
            $request->new_password
        );
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }
}
