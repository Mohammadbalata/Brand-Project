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
        $file = fopen(database_path('data/landmarks.csv'), 'r');
        while (($row = fgetcsv($file)) !== false) {

            if (count($row) < 6) {
                continue;
            }

            [$name, $neighborhoodName, $municipalityName, $govName, $lng, $lat] = $row;

            $governorate = Governorate::where('name', trim($govName))->first();

            if (!$governorate) {

                continue;
            }

            $municipality = Municipality::where('name', trim($municipalityName))
                ->where('governorate_id', $governorate->id)
                ->first();

            if (!$municipality) {
                continue;
            }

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
