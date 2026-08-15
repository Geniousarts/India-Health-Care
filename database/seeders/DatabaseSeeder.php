<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Only seed if tables are empty or use updateOrCreate
        $this->call([
            // SpecialtySeeder::class,
            // ServiceSeeder::class,
            // HospitalSeeder::class,
            // DoctorSeeder::class,
            EducationSeeder::class,
            VideoSeeder::class,
        ]);
    }
}
