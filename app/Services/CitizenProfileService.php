<?php

namespace App\Services;

use App\Enums\CitizenVerificationStatus;
use App\Http\Requests\Citizen\UpdateCitizenProfileRequest;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use App\Http\Requests\Citizen\UpdateCurrentLocationRequest;
use App\Models\Neighborhood;

class CitizenProfileService
{

    public function getCitizenProfile($citizen)
    {
        return jsonResponse(
            true,
            200,
            __('app.api.messages.citizen_profile_retrieved_successfully'),
            ['citizen' => $citizen,]
        );
    }

    public function updateCitizenProfile(UpdateCitizenProfileRequest $request)
    {
        $citizen = $request->user();

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')
                ->store('avatars',config('filesystems.default'));
        }
        try {
            DB::beginTransaction();

            $fullName = sprintf(
                '%s %s %s %s',
                $request->first_name ?? $citizen->first_name,
                $request->father_name ?? $citizen->father_name,
                $request->grandfather_name ?? $citizen->grandfather_name,
                $request->family_name ?? $citizen->family_name
            );
            $data = [
                'avatar' => $path ?? $citizen->avatar,
                'family_members_number' => (int) ($request->family_members_number ?? $citizen->family_members_number),
                'full_name' => $fullName,
                'mother_name' => $request->mother_name ?? $citizen->mother_name,
                'place_of_birth' => $request->place_of_birth ?? $citizen->place_of_birth,
                'country' => $request->country ?? $citizen->country,
                'date_of_birth' => $request->date_of_birth ?? $citizen->date_of_birth,
                'gender' => $request->gender ?? $citizen->gender,
                'marital_status' => $request->marital_status ?? $citizen->marital_status,
                'whatsapp_number' => $request->whatsapp_number ?? $citizen->whatsapp_number,
                'verification_status' => CitizenVerificationStatus::VERIFIED,
            ];

            $citizen->update($data);

            DB::commit();

            return jsonResponse(
                true,
                200,
                __('app.api.messages.citizen_profile_updated_successfully'),
                ['citizen' => $citizen]
            );
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // Handle unique constraint violations
            if ($e->getCode() === '23000') { 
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

        return jsonResponse(
            true,
            200,
            __('app.api.messages.citizen_profile_updated_successfully'),
            ['citizen' => $citizen]
        );
    }

    public function updateCurrentLocation(UpdateCurrentLocationRequest $request)
    {
        $citizen = $request->user();
        $neighborhood = Neighborhood::where('id', $request->neighborhood_id)->select('id', 'name', 'name_en')->first();
        $data = [
            'latitude' => $request->latitude ?? $citizen->current_location['latitude'],
            'longitude' => $request->longitude ?? $citizen->current_location['longitude'],
            'address' => $request->address ?? $citizen->current_location['address'],
            'neighborhood' => $neighborhood ?? $citizen->current_location['neighborhood'],
            'landmark' => $request->landmark ?? $citizen->current_location['landmark'],
            'street' => $request->street ?? $citizen->current_location['street'],
            'house_number' => $request->house_number ?? $citizen->current_location['house_number'],
            'created_at' => !$citizen->current_location['created_at'] ?? now(),
            'updated_at' => now(),
        ];
        $citizen->update([
            'current_location' => $data,
        ]);

        return jsonResponse(
            true,
            200,
            __('app.api.messages.current_location_updated_successfully'),
            ['citizen' => $citizen]
        );
    }
}
