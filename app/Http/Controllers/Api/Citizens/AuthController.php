<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CitizenAuthService;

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

    public function completeCitizenSignup(Request $request)
    {
        $request->validate([
            'nationalId' => 'required|string',
            'firstName' => 'required|string',
            'fatherName' => 'required|string',
            'grandfatherName' => 'required|string',
            'familyName' => 'required|string',
            'password' => 'required|string|min:6',
            'familyMembersNumber' => 'required|integer|min:1',
            'phoneNumber' => 'required|string',
            'email' => 'required|email',
        ]);

        $uploads = $request->file();

        return $this->authService->completeCitizenSignup($request->all(), $uploads);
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
