<?php

namespace App\Services;

use App\Models\Citizen;
use App\Services\StorageService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\ForbiddenHttpException;
use Tymon\JWTAuth\Facades\JWTAuth;

class CitizenAuthService
{
    // protected StorageService $storageService;

    // public function __construct(StorageService $storageService)
    // {
    //     $this->storageService = $storageService;
    // }

    /**
     * Complete citizen signup
     */
    public function completeCitizenSignup(array $dto, $uploads = null)
    {
        $citizen = Citizen::where('national_id', $dto['nationalId'])->first();

        if (!$citizen) {
            return jsonResponse(false, 401, 'المستخدم غير موجود');
        }

        if ($citizen->password) {
            return jsonResponse(false, 409, 'تم إكمال التسجيل مسبقاً. يرجى تسجيل الدخول.');
        }

        if ($citizen->verification_status !== 'NATIONAL_ID_VERIFIED') {
            return jsonResponse(false, 403, 'يجب إكمال التحقق من الهوية قبل التسجيل');
        }

        // $avatar = null;
        // if ($uploads && isset($uploads['avatar'])) {
        //     $file = $this->storageService->handleUpload($uploads['avatar'], 'avatars');
        //     $avatar = $file['url'];
        // }

        $hashed = Hash::make($dto['password']);

        try {
            DB::beginTransaction();

            $citizen->update([
                // 'avatar' => $avatar,
                'password' => $hashed,
                'family_members_number' => (int)$dto['familyMembersNumber'],
                'full_name' => "{$dto['firstName']} {$dto['fatherName']} {$dto['grandfatherName']} {$dto['familyName']}",
                'phone_number' => $dto['phoneNumber'],
                'email' => $dto['email'],
                'whatsapp_number' => $dto['whatsappNumber'],
                'verification_status' => 'QUESTIONS_VERIFIED',
            ]);

            DB::commit();

            $token = $citizen->createToken('api-token')->plainTextToken;

            return [
                'success' => true,
                'message' => 'تم إكمال التسجيل بنجاح',
                'user' => $citizen->makeHidden('password'),
                'token' => $token,
            ];
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // Handle unique constraint violations
            if ($e->getCode() === '23000') { // SQLSTATE 23000 = integrity constraint violation
                $msg = $e->getMessage();
                if (str_contains($msg, 'email')) {
                    throw new ConflictHttpException('البريد الإلكتروني مستخدم بالفعل');
                }
                if (str_contains($msg, 'phone_number')) {
                    throw new ConflictHttpException('رقم الهاتف مستخدم بالفعل');
                }
                if (str_contains($msg, 'whatsapp_number')) {
                    throw new ConflictHttpException('رقم الواتساب مستخدم بالفعل');
                }
                throw new ConflictHttpException('البيانات المدخلة مستخدمة بالفعل');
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
            // throw new UnauthorizedHttpException('', 'المستخدم غير موجود');
            return jsonResponse(false, 401, 'المستخدم غير موجود');
        }

        if (!$citizen->password) {
            return jsonResponse(false, 403, 'لم يتم إكمال التسجيل بعد');
        }

        if (!Hash::check($password, $citizen->password)) {
            // throw new UnauthorizedHttpException('', 'كلمة المرور غير صحيحة');
            return jsonResponse(false, 401, 'كلمة المرور غير صحيحة');
        }

        $token = $citizen->createToken('api-token')->plainTextToken;

        return [
            'success' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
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
            return jsonResponse(false, 401, 'المستخدم غير موجود');
        }

        if (!$existingCitizen->password) {
            return jsonResponse(false, 403, 'التسجيل غير مكتمل');
        }

        if (!Hash::check($dto['oldPassword'], $existingCitizen->password)) {
            return jsonResponse(false, 401, 'كلمة المرور القديمة غير صحيحة');
        }

        $existingCitizen->password = $dto['newPassword'];
        $existingCitizen->save();

        return [
            'success' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح',
        ];
    }
}
