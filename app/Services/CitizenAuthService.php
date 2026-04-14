<?php

namespace App\Services;

use App\Enums\CitizenVerificationStatus;
use App\Http\Requests\Citizen\CompleteCitizenSignupRequest;
use App\Models\Citizen;
use App\Services\StorageService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\ForbiddenHttpException;
use Tymon\JWTAuth\Facades\JWTAuth;

class CitizenAuthService
{
    /**
     * Complete citizen signup
     */
    public function completeCitizenSignup(CompleteCitizenSignupRequest $request)
    {
        $citizen = Citizen::where('national_id', $request->national_id)->first();

        if (!$citizen) {
            return errorResponse(__('app.api.messages.citizen_not_found'), 404);
        }

        // $existingCitizenWithEmail = Citizen::where('email', $request->email)
        //     ->where('id', '!=', $citizen->id)
        //     ->first();

        // if ($existingCitizenWithEmail) {
        //     return errorResponse(
        //         __('app.api.messages.email_already_registered'),
        //         409
        //     );
        // }

        // if ($citizen->email_verified_at === null) {
        //     return errorResponse(__('app.api.messages.email_not_verified'), 400);
        // }

        // if ($citizen->email !== $request->email) {
        //     return errorResponse(__('app.api.messages.email_not_match'), 400);
        // }

        if ($citizen->password) {
            return errorResponse(__('app.api.messages.citizen_already_registered'), 409);
        }

        if ($citizen->verification_status !== CitizenVerificationStatus::NATIONAL_ID_VERIFIED) {
            return errorResponse(__('app.api.citizen_verification_required'), 403);
        }

        $path = null;
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')
                ->store('avatars', config('filesystems.default'));
        }

        try {
            DB::beginTransaction();

            $citizen->update([
                'avatar' => $path ?? $citizen->avatar,
                'password' => Hash::make($request->password),
                'family_members_number' => (int) $request->family_members_number,
                'email' => $request->email,
                // 'full_name' => "{$request->first_name} {$request->father_name} {$request->grandfather_name} {$request->family_name}",
                'phone_number' => $request->phone_number,
                'whatsapp_number' => $request->whatsapp_number,
                'alternate_phone_number' => $request->alternate_phone_number,
                'verification_status' => CitizenVerificationStatus::QUESTIONS_VERIFIED,
            ]);

            DB::commit();

            $token = $citizen->createToken('api-token')->plainTextToken;

            return jsonResponse(true, 200, __('app.api.messages.citizen_signup_completed_successfully'), [
                'citizen' => $citizen->makeHidden('password'),
                'token' => $token,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            if ($e->getCode() === '23000') {
                return jsonResponse(false, 409, __('app.api.validation_messages.data_already_registered'));
            }

            return jsonResponse(false, 500, __('app.api.messages.server_error'));
        }
    }

    /**
     * Citizen login
     */
    public function citizenLogin(string $nationalId, string $password)
    {
        $citizen = Citizen::where('national_id', $nationalId)->first();

        if (!$citizen) {
            return jsonResponse(false, 401, __('app.api.messages.citizen_not_found'));
        }

        if (!$citizen->is_active) {
            return jsonResponse(false, 401, __('app.api.messages.unable_to_login'));
        }

        if (!$citizen->password) {
            return jsonResponse(false, 403, __('app.api.messages.citizen_signup_not_completed'));
        }

        if (!Hash::check($password, $citizen->password)) {
            return jsonResponse(false, 401, __('app.api.messages.invalid_credentials'));
        }

        $token = $citizen->createToken('api-token')->plainTextToken;

        return jsonResponse(true, 200, __('app.api.messages.login_successfully'), [
            'citizen' => $citizen->makeHidden('password'),
            'token' => $token,
        ]);
    }

    /**
     * Change citizen password
     */
    public function citizenChangePassword(array $dto, Citizen $citizen)
    {
        $existingCitizen = Citizen::where('id', $citizen->id)->first(['id', 'password']);

        if (!$existingCitizen) {
            return jsonResponse(false, 401, __('app.api.messages.citizen_not_found'));
        }

        if (!$existingCitizen->password) {
            return jsonResponse(false, 403, __('app.api.messages.citizen_signup_not_completed'));
        }

        if (!Hash::check($dto['oldPassword'], $existingCitizen->password)) {
            return jsonResponse(false, 401, __('app.api.messages.invalid_credentials'));
        }

        $existingCitizen->password = $dto['newPassword'];
        $existingCitizen->save();

        return [
            'success' => true,
            'message' => __('app.api.messages.password_changed_successfully'),
        ];
    }
}
