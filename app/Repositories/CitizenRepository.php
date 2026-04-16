<?php

namespace App\Repositories;

use App\Models\Citizen;

class CitizenRepository
{
    public function findByNationalId(string $nationalId): ?Citizen
    {
        return Citizen::where('national_id', $nationalId)->first();
    }

    public function findByEmail(string $email): ?Citizen
    {
        return Citizen::where('email', $email)->first();
    }

    public function findByPhoneNumber(string $phoneNumber): ?Citizen
    {
        return Citizen::where('phone_number', $phoneNumber)->first();
    }
}