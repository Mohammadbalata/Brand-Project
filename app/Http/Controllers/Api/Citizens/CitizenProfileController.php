<?php

namespace App\Http\Controllers\Api\Citizens;

use App\Http\Requests\Citizen\UpdateCitizenProfileRequest;
use App\Http\Requests\Citizen\UpdateCurrentLocationRequest;
use App\Models\User;
use App\Services\CitizenProfileService;
use Illuminate\Http\Request;

class CitizenProfileController
{

    public function __construct(protected CitizenProfileService $citizenProfileService)
    {
        
    }

    public function getCitizenProfile(Request $request)
    {
        return $this->citizenProfileService->getCitizenProfile($request->user());
    }

    public function updateCitizenProfile(UpdateCitizenProfileRequest $request)
    {
        return $this->citizenProfileService->updateCitizenProfile($request);
    }

    public function updateCurrentLocation(UpdateCurrentLocationRequest $request)
    {
        return $this->citizenProfileService->updateCurrentLocation($request);
    }
}
