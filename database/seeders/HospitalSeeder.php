<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(
            database_path('json/hospitals.json')
        );

        $hospitals = json_decode($json, true);

        foreach ($hospitals as $hospital) {
            DB::table('hospitals')->insert([
                'name' => $hospital['name'] ?? 'Unknown Hospital',
                'slug' => $hospital['slug'] ?? str_slug($hospital['name'] ?? 'unknown-hospital'),
                'phone' => $hospital['phone'] ?? '',
                'email' => $hospital['email'] ?? '',
                'address' => $hospital['address'] ?? '',
                'location_ids' => json_encode($hospital['location_ids'] ?? []),
                'doctor_ids' => json_encode($hospital['doctor_ids'] ?? []),
                'facilities_ids' => json_encode($hospital['facilities_ids'] ?? []),
                'specialty_ids' => json_encode($hospital['specialty_ids'] ?? []),
                'year_established' => $hospital['year_established'] ?? 2020,
                'number_of_beds' => $hospital['number_of_beds'] ?? 100,
                'short_description' => $hospital['short_description'] ?? '',
                'small_image' => $hospital['small_image'] ?? 'upload/hospital/default.jpg',
                'image' => $hospital['image'] ?? 'upload/hospital/default.jpg',
                'logo' => $hospital['logo'] ?? 'upload/hospital/default-logo.png',
                'text' => $hospital['text'] ?? '',
                'rating' => $hospital['rating'] ?? 4.0,
                'featured' => $hospital['featured'] ?? 0,
                'status' => $hospital['status'] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
