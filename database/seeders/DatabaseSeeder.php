<?php

namespace Database\Seeders;

use App\Models\Hospital;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        //  Hospital::factory(50)->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            //  UsersSeeder::class,
            //  SiteSettingsSeeder::class,
            //  SmtpSettingsSeeder::class,
            // RolesAndPermissionsSeeder::class,
            // FacilitySeeder::class,
            // TestimonialSeeder::class,
            //  SpecialtySeeder::class,
            //  BlogCategorySeeder::class,
            //  BlogTagSeeder::class,
            //  BlogSeeder::class,
            ServiceSeeder::class,
            EducationSeeder::class,
            //  LocationSeeder::class,
            //    DoctorSeeder::class,
        ]);
    }
}
