<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Governorate;
use App\Models\Municipality;
use App\Models\Neighborhood;
use App\Models\Landmark;
use Illuminate\Support\Facades\Log;

class FullLocationSeeder extends Seeder
{
    public function run(): void
    {
        // $this->seedGovernorates();
        // $this->seedMunicipalities();
        // $this->seedNeighborhoods();
        $this->seedLandmarks();
    }

    private function seedGovernorates()
    {
        $file = fopen(database_path('data/governorates.csv'), 'r');

        while (($row = fgetcsv($file)) !== false) {
            [$name, $lng, $lat] = $row;

            Governorate::firstOrCreate([
                'name' => trim($name)
            ], [
                'longitude' => $lng,
                'latitude' => $lat
            ]);
        }

        fclose($file);
    }

    private function seedMunicipalities()
    {
        $file = fopen(database_path('data/municipalities.csv'), 'r');

        while (($row = fgetcsv($file)) !== false) {
            [$govName, $name, $lng, $lat] = $row;

            $gov = Governorate::where('name', trim($govName))->first();

            if (!$gov) continue;

            Municipality::firstOrCreate([
                'name' => trim($name),
                'governorate_id' => $gov->id
            ], [
                'longitude' => $lng,
                'latitude' => $lat
            ]);
        }

        fclose($file);
    }

    private function seedNeighborhoods()
    {
        $file = fopen(database_path('data/neighborhoods.csv'), 'r');

        while (($row = fgetcsv($file)) !== false) {
            [$name, $municipalityName, $govName, $lng, $lat] = $row;

            $municipality = Municipality::where('name', trim($municipalityName))->first();

            if (!$municipality) {
                Log::info('Municipality not found', [
                    'municipalityName' => $municipalityName,
                    'govName' => $govName
                ]);
                continue;
            }

            Neighborhood::firstOrCreate([
                'name' => trim($name),
                'municipality_id' => $municipality->id
            ], [
                'longitude' => $lng,
                'latitude' => $lat
            ]);
        }

        fclose($file);
    }

    private function seedLandmarks()
    {
        $file = fopen(database_path('data/new_landmarks.csv'), 'r');
        $skipped = [
            'invalid_row' => 0,
            'missing_governorate' => 0,
            'missing_municipality' => 0,
            'missing_neighborhood' => 0,
        ];

        $created = 0;
        while (($row = fgetcsv($file)) !== false) {

            // Skip invalid rows
            if (count($row) < 6) {
                $skipped['invalid_row']++;
                continue;
            }

            [$name, $neighborhoodName, $municipalityName, $govName, $lng, $lat] = $row;

            // 1. Find Governorate
            $governorate = Governorate::where('name', trim($govName))->first();

            if (!$governorate) {
                $skipped['missing_governorate']++;
                Log::info('Governorate not found', [
                    'govName' => $govName
                ]);
                continue;
            }

            // 2. Find Municipality داخل المحافظة
            $municipality = Municipality::where('name', trim($municipalityName))
                ->where('governorate_id', $governorate->id)
                ->first();

            if (!$municipality) {
                $skipped['missing_municipality']++;
                continue;
            }

            // 3. Find Neighborhood داخل البلدية (🔥 حل المشكلة هنا)
            $neighborhood = Neighborhood::where('name', trim($neighborhoodName))
                ->where('municipality_id', $municipality->id)
                ->first();

            if (!$neighborhood) {
                $skipped['missing_neighborhood']++;
                continue;
            }

            // 4. Create Landmark
            Landmark::create([
                'name' => trim($name),
                'neighborhood_id' => $neighborhood->id,
                'longitude' => $lng,
                'latitude' => $lat
            ]);
        }

        fclose($file);

        Log::error('Landmarks seeded successfully', [
            'created' => $created,
            'skipped' => $skipped
        ]);
    }
}
