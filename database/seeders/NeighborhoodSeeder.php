<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NeighborhoodSeeder extends Seeder
{
    public function run(): void
    {
        $neighborhoods = [
            ['name' => 'حي قاع القرين', 'latitude' => 31.312136, 'longitude' => 34.322571],
            ['name' => 'حي المنارة', 'latitude' => 31.312481, 'longitude' => 34.308956],
            ['name' => 'حي البطن السمين', 'latitude' => 31.338725, 'longitude' => 34.293492],
            ['name' => 'حي المواصي الجنوبي', 'latitude' => 31.350169, 'longitude' => 34.257856],
            ['name' => 'حي قيزان أبو رشوان', 'latitude' => 31.32892, 'longitude' => 34.283064],
            ['name' => 'حي جورت اللوت', 'latitude' => 31.332005, 'longitude' => 34.303409],
            ['name' => 'حي السلام', 'latitude' => 31.303201, 'longitude' => 34.293245],
            ['name' => 'حي قيزان النجار', 'latitude' => 31.320056, 'longitude' => 34.293727],
            ['name' => 'حي المواصي الشمالي', 'latitude' => 31.378993, 'longitude' => 34.291451],
            ['name' => 'حي التحرير', 'latitude' => 31.341646, 'longitude' => 34.271494],
            ['name' => 'حي السطر', 'latitude' => 31.363714, 'longitude' => 34.321218],
            ['name' => 'حي معن', 'latitude' => 31.329971, 'longitude' => 34.31607],
            ['name' => 'حي الجلاء', 'latitude' => 31.377936, 'longitude' => 34.312917],
            ['name' => 'حي النصر', 'latitude' => 31.364591, 'longitude' => 34.292537],
            ['name' => 'حي الأمل', 'latitude' => 31.356017, 'longitude' => 34.298724],
            ['name' => 'حي المعسكر', 'latitude' => 31.348462, 'longitude' => 34.292917],
            ['name' => 'حي مركز المدينة', 'latitude' => 31.343805, 'longitude' => 34.302888],
            ['name' => 'حي الكتيبة', 'latitude' => 31.356724, 'longitude' => 34.307157],
            ['name' => 'حي المحطة', 'latitude' => 31.350257, 'longitude' => 34.312577],
            ['name' => 'حي الشيخ ناصر', 'latitude' => 31.340147, 'longitude' => 34.311497],
        ];

        DB::table('neighborhoods')->insert($neighborhoods);
    }
}
