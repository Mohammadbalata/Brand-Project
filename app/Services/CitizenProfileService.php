<?php

namespace App\Services;

use App\Enums\CitizenVerificationStatus;
use App\Http\Requests\Citizen\UpdateCitizenProfileRequest;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use App\Http\Requests\Citizen\UpdateCurrentLocationRequest;
use App\Models\Citizen;
use App\Models\Governorate;
use App\Models\Landmark;
use App\Models\Municipality;
use App\Models\Neighborhood;

class CitizenProfileService
{

    public function __construct(protected LocationService $locationService) {}

    public function getCitizenProfile($citizen)
    {
        return jsonResponse(
            true,
            200,
            __('app.api.messages.citizen_profile_retrieved_successfully'),
            ['citizen' => $citizen]
        );
    }

    public function updateCitizenProfile(UpdateCitizenProfileRequest $request)
    {
        $citizen = Citizen::where('id', $request->user()->id)->first();

        if (!$citizen) {
            return jsonResponse(false, 404, __('app.api.messages.citizen_not_found'));
        }

        try {
            DB::beginTransaction();

            // Prepare the update data generically from request
            $data = $this->prepareProfileData($request, $citizen);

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
            return $this->handleUpdateError($e);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateCurrentLocation(UpdateCurrentLocationRequest $request)
    {
        $citizen = $request->user();

        if ($request->accommodation_type === 'outside_gaza') {
            $data = $this->locationService->buildPayloadForOutsideGaza($request->all(), $citizen->current_location);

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

        $resolved = $this->locationService->resolve($request->all());

        if (!$this->locationService->validate($request->all(), $resolved)) {
            return jsonResponse(false, 400, __('app.api.messages.invalid_location'));
        }

        $data = $this->locationService->buildPayloadForInsideGaza(
            $request->all(),
            $citizen->current_location,
            $resolved
        );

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

    /**
     * Prepare data from request, handling files and special fields.
     */
    private function prepareProfileData(UpdateCitizenProfileRequest $request, Citizen $citizen): array
    {
        // Get all validated data except special handling fields
        $data = collect($request->validated())
            ->except(['avatar', 'first_name', 'father_name', 'grandfather_name', 'family_name', 'id'])
            ->toArray();

        // Handle Avatar File Upload
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', config('filesystems.default'));
        }

        // Handle alternate_phone_number
        // if ($request->has('alternate_phone_number')) {
        //     $data['alternate_phone_number'] = $request->alternate_phone_number;
        // }

        // Handle Full Name construction from components
        $data['full_name'] = $this->formatFullName($request, $citizen);

        // Always set to VERIFIED upon profile completion/update
        $data['verification_status'] = CitizenVerificationStatus::VERIFIED;

        return $data;
    }

    /**
     * Concatenate full name from parts, falling back to existing name if parts are missing.
     */
    private function formatFullName(UpdateCitizenProfileRequest $request, Citizen $citizen): string
    {
        // Explode existing full_name to get fallback parts if some inputs are missing
        $parts = explode(' ', $citizen->full_name ?? '');

        $firstName       = $request->first_name ?? ($parts[0] ?? '');
        $fatherName      = $request->father_name ?? ($parts[1] ?? '');
        $grandfatherName = $request->grandfather_name ?? ($parts[2] ?? '');
        $familyName      = $request->family_name ?? ($parts[3] ?? '');

        return trim(implode(' ', array_filter([$firstName, $fatherName, $grandfatherName, $familyName])));
    }

    /**
     * Specific error handling for database constraint violations.
     */
    private function handleUpdateError(\Illuminate\Database\QueryException $e): \Illuminate\Http\JsonResponse
    {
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
}
