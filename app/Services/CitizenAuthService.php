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
            return jsonResponse(false, 401, __('app.api.messages.citizen_not_found'));
        }

        if ($citizen->password) {
            return jsonResponse(false, 409, __('app.api.messages.citizen_already_registered'));
        }

        if ($citizen->verification_status !== CitizenVerificationStatus::NATIONAL_ID_VERIFIED) {
            return jsonResponse(false, 403, __('app.api.citizen_verification_required'));
        }


        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')
                ->store('avatars', 'public');
        }

        $hashed = Hash::make($request->password);

        try {
            DB::beginTransaction();

            $citizen->update([
                'avatar' => $path ?? null,
                'password' => $hashed,
                'family_members_number' => (int)$request->family_members_number,
                'full_name' => "{$request->first_name} {$request->father_name} {$request->grandfather_name} {$request->family_name}",
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'whatsapp_number' => $request->whatsapp_number,
                'verification_status' => CitizenVerificationStatus::QUESTIONS_VERIFIED,
            ]);

            DB::commit();

            $token = $citizen->createToken('api-token')->plainTextToken;

            return [
                'success' => true,
                'message' => __('app.api.messages.citizen_signup_completed_successfully'),
                'citizen' => $citizen->makeHidden('password'),
                'token' => $token,
            ];
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // Handle unique constraint violations
            if ($e->getCode() === '23000') { // SQLSTATE 23000 = integrity constraint violation
                $msg = $e->getMessage();
                if (str_contains($msg, 'email')) {
                    throw new ConflictHttpException(__('app.api.validation_messages.email_already_registered'));
                }
                if (str_contains($msg, 'phone_number')) {
                    throw new ConflictHttpException(__('app.api.validation_messages.phone_number_already_registered'));
                }
                if (str_contains($msg, 'whatsapp_number')) {
                    throw new ConflictHttpException(__('app.api.validation_messages.whatsapp_number_already_registered'));
                }
                throw new ConflictHttpException(__('app.api.validation_messages.data_already_registered'));
            }

            throw $e;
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

        return [
            'success' => true,
            'message' => __('app.api.messages.login_successfully'),
            'user' => $citizen->makeHidden('password'),
            'token' => $token,
        ];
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
