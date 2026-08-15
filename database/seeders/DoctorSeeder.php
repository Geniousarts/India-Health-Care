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

            DB::table('doctors')->updateOrInsert(
                ['slug' => $doctor['slug']],
                [
                    'first_name' => $doctor['first_name'],
                    'middle_name' => $doctor['middle_name'],
                    'last_name' => $doctor['last_name'],
                    'email' => $doctor['email'],
                    'phone' => $doctor['phone'],
                    'gender' => $doctor['gender'],
                    'hospital_id' => $doctor['hospital_id'],
                    'consultation_price' => $doctor['consultation_price'],
                    'address' => $doctor['address'],
                    'short_description' => $doctor['short_description'],
                    'text' => $doctor['text'],
                    'bio' => $doctor['bio'],
                    'rating' => $doctor['rating'],
                    'featured' => $doctor['featured'],
                    'profile_image' => $doctor['profile_image'] ?? 'upload/doctor/default.jpg',
                    'status' => $doctor['status'],
                    'updated_at' => now(),
                ]
            );

            $doctorId = DB::table('doctors')->where('slug', $doctor['slug'])->value('id');

            // Sync specialties
            DB::table('doctor_specialty')->where('doctor_id', $doctorId)->delete();

            foreach ($doctor['specialty_ids'] as $specialtyId) {
                DB::table('doctor_specialty')->insert([
                    'doctor_id' => $doctorId,
                    'specialty_id' => $specialtyId,
                ]);
            }

            // Sync services
            DB::table('doctor_service')->where('doctor_id', $doctorId)->delete();

            foreach ($doctor['service_ids'] as $serviceId) {
                DB::table('doctor_service')->insert([
                    'doctor_id' => $doctorId,
                    'service_id' => $serviceId,
                ]);
            }
        }

        // Give every other doctor deterministic dummy specialties and services
        $jsonSlugs = array_column($doctors, 'slug');
        $specialtyIds = DB::table('specialties')->pluck('id')->all();
        $serviceIds = DB::table('services')->pluck('id')->all();

        $remaining = DB::table('doctors')
            ->whereNotIn('slug', $jsonSlugs)
            ->pluck('id')
            ->all();

        foreach ($remaining as $doctorId) {
            $specialtyId = $specialtyIds[$doctorId % count($specialtyIds)];
            $serviceId = $serviceIds[$doctorId % count($serviceIds)];

            DB::table('doctor_specialty')->updateOrInsert(
                ['doctor_id' => $doctorId, 'specialty_id' => $specialtyId]
            );

            DB::table('doctor_service')->updateOrInsert(
                ['doctor_id' => $doctorId, 'service_id' => $serviceId]
            );
        }
    }
}
