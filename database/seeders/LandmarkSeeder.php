<?php

namespace Database\Seeders;

use App\Models\Governorate;
use App\Models\Landmark;
use App\Models\Municipality;
use App\Models\Neighborhood;
use Illuminate\Database\Seeder;

class LandmarkSeeder extends Seeder
{
    public function run(): void
    {

        $file = fopen(database_path('data/new_landmarks.csv'), 'r');
        while (($row = fgetcsv($file)) !== false) {

            // Skip invalid rows
            if (count($row) < 6) {
                continue;
            }

            [$name, $neighborhoodName, $municipalityName, $govName, $lng, $lat] = $row;

            // 1. Find Governorate
            $governorate = Governorate::where('name', trim($govName))->first();

            if (!$governorate) {

                continue;
            }

            // 2. Find Municipality داخل المحافظة
            $municipality = Municipality::where('name', trim($municipalityName))
                ->where('governorate_id', $governorate->id)
                ->first();

            if (!$municipality) {
                continue;
            }

            // 3. Find Neighborhood داخل البلدية (🔥 حل المشكلة هنا)
            $neighborhood = Neighborhood::where('name', trim($neighborhoodName))
                ->where('municipality_id', $municipality->id)
                ->first();

            if (!$neighborhood) {
                continue;
            }

            // 4. Create Landmark
            Landmark::firstOrCreate(
                [
                    'name'            => trim($name),
                    'neighborhood_id' => $neighborhood->id,
                ],
                [
                    'longitude'       => $lng,
                    'latitude'        => $lat,
                ]
            );
        }

        fclose($file);
    }
}
