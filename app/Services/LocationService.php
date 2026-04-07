<?php

namespace App\Services;

use App\Models\Governorate;
use App\Models\Municipality;
use App\Models\Neighborhood;
use App\Models\Landmark;

class LocationService
{
    /**
     * Load location models only if provided
     */
    public function resolve(array $data): array
    {
        $governorate = !empty($data['governorate_id'])
            ? Governorate::select('id', 'name')->find($data['governorate_id'])
            : null;

        $municipality = !empty($data['municipality_id'])
            ? Municipality::select('id', 'name', 'governorate_id')->find($data['municipality_id'])
            : null;

        $neighborhood = !empty($data['neighborhood_id'])
            ? Neighborhood::select('id', 'name', 'municipality_id')->find($data['neighborhood_id'])
            : null;

        $landmark = !empty($data['landmark_id'])
            ? Landmark::select('id', 'name', 'neighborhood_id')->find($data['landmark_id'])
            : null;

        return compact('governorate', 'municipality', 'neighborhood', 'landmark');
    }

    public function validate(array $data, array $resolved): bool
    {
        $governorate = $resolved['governorate'];
        $municipality = $resolved['municipality'];
        $neighborhood = $resolved['neighborhood'];
        $landmark = $resolved['landmark'];

        if (
            (!empty($data['governorate_id']) && !$governorate) ||
            (!empty($data['municipality_id']) && (!$municipality || $municipality->governorate_id != $data['governorate_id'])) ||
            (!empty($data['neighborhood_id']) && (!$neighborhood || $neighborhood->municipality_id != $data['municipality_id'])) ||
            (!empty($data['landmark_id']) && (!$landmark || $landmark->neighborhood_id != $data['neighborhood_id']))
        ) {
            return false;
        }

        return true;
    }

    public function buildPayloadForInsideGaza(array $data, $existingLocation = null, array $resolved = []): array
    {
        $governorate = $resolved['governorate'] ?? null;
        $municipality = $resolved['municipality'] ?? null;
        $neighborhood = $resolved['neighborhood'] ?? null;
        $landmark = $resolved['landmark'] ?? null;

        return [
            'accommodation_type' => 'in_gaza',
            'latitude' => $data['latitude'] ?? data_get($existingLocation, 'latitude'),
            'longitude' => $data['longitude'] ?? data_get($existingLocation, 'longitude'),
            'address' => $data['address'] ?? data_get($existingLocation, 'address'),

            'governorate' => $governorate ? [
                'id' => $governorate->id,
                'name' => $governorate->name,
            ] : data_get($existingLocation, 'governorate'),

            'municipality' => $municipality ? [
                'id' => $municipality->id,
                'name' => $municipality->name,
            ] : data_get($existingLocation, 'municipality'),

            'neighborhood' => $neighborhood ? [
                'id' => $neighborhood->id,
                'name' => $neighborhood->name,
            ] : data_get($existingLocation, 'neighborhood'),

            'landmark' => $landmark ? [
                'id' => $landmark->id,
                'name' => $landmark->name,
            ] : data_get($existingLocation, 'landmark'),

            'street' => $data['street'] ?? data_get($existingLocation, 'street'),
            'house_number' => $data['house_number'] ?? data_get($existingLocation, 'house_number'),

            'created_at' => data_get($existingLocation, 'created_at', now()),
            'updated_at' => now(),
        ];
    }

    public function buildPayloadForOutsideGaza(array $data, $existingLocation = null): array
    {
        return [
            'accommodation_type' => 'outside_gaza',
            'address' => $data['address'] ?? data_get($existingLocation, 'address'),
            'created_at' => data_get($existingLocation, 'created_at', now()),
            'updated_at' => now(),
        ];
    }
}
