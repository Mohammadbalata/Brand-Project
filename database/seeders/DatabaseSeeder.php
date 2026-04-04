<?php

namespace Database\Seeders;

use App\Models\Citizen;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();


        $this->call([
            // NeighborhoodSeeder::class,
        ]);


        // $user = User::create([
        //     'name' => 'Super Admin',
        //     'email' => 'superadmin@example.com',
        //     'password' => bcrypt('password'),
        //     'is_active' => true,
        // ]);


        // $user->assignRole('super_admin');

        // $user->save();


        // Citizen::create([
        //     'national_id' => '1234567890',
        //     'full_name' => 'Test Citizen',
        //     'phone_number' => '0591234567',
        //     'email' => 'citizen@test.com',
        //     'password' => Hash::make('password123'),
        //     'verification_status' => 'PENDING'
        // ]);
    }
}
