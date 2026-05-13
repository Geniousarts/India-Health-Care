<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        // Read JSON file
        $json = file_get_contents(
            database_path('json/doctors.json')
        );

        // Convert JSON to Array
        $doctors = json_decode($json, true);

        // Insert Data
        foreach ($doctors as $doctor) {

            DB::table('doctors')->insert([

                'first_name' => $doctor['first_name'],
                'middle_name' => $doctor['middle_name'],
                'last_name' => $doctor['last_name'],
                'slug' => $doctor['slug'],
                'email' => $doctor['email'],
                'phone' => $doctor['phone'],
                'gender' => $doctor['gender'],

                'hospital_id' => $doctor['hospital_id'],

                'specialty_ids' => json_encode($doctor['specialty_ids']),
                'service_ids' => json_encode($doctor['service_ids']),
                'education_ids' => json_encode($doctor['education_ids']),

                'consultation_price' => $doctor['consultation_price'],
                'address' => $doctor['address'],
                'short_description' => $doctor['short_description'],
                'text' => $doctor['text'],
                'bio' => $doctor['bio'],

                'rating' => $doctor['rating'],
                'featured' => $doctor['featured'],
                'profile_image' => $doctor['profile_image'] ?? 'upload/doctor/default.jpg',
                'status' => $doctor['status'],

                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
