<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {

        $doctors = [

            [
                'first_name' => 'Rajesh',
                'middle_name' => '',
                'last_name' => 'Sharma',
                'email' => 'rajesh.sharma@example.com',
                'phone' => '9876543210',
                'gender' => 'male',
                'hospital_id' => 1,
                'specialty_ids' => json_encode([1, 2]),
                'service_ids' => json_encode([1, 3]),
                'education_ids' => json_encode([1]),
                'consultation_price' => 800,
                'address' => 'New Delhi, India',
                'short_description' => 'Senior cardiologist with 15 years of experience.',
                'text' => 'Dr. Rajesh Sharma specializes in treating heart diseases and cardiovascular disorders.',
                'bio' => 'MBBS, MD (Cardiology). Practicing cardiology for more than 15 years.',
                'rating' => 4.8,
                'featured' => 1,
                'profile_image' => 'upload/doctors/doctor1.jpg',
                'status' => 1,
            ],

            [
                'first_name' => 'Priya',
                'middle_name' => '',
                'last_name' => 'Mehta',
                'email' => 'priya.mehta@example.com',
                'phone' => '9876543211',
                'gender' => 'female',
                'hospital_id' => 1,
                'specialty_ids' => json_encode([3]),
                'service_ids' => json_encode([2]),
                'education_ids' => json_encode([2]),
                'consultation_price' => 700,
                'address' => 'Mumbai, India',
                'short_description' => 'Experienced pediatric specialist.',
                'text' => 'Dr. Priya Mehta focuses on child healthcare and pediatric treatments.',
                'bio' => 'MBBS, MD (Pediatrics). 10 years experience treating children.',
                'rating' => 4.7,
                'featured' => 0,
                'profile_image' => 'upload/doctors/doctor2.jpg',
                'status' => 1,
            ],

            [
                'first_name' => 'Amit',
                'middle_name' => '',
                'last_name' => 'Gupta',
                'email' => 'amit.gupta@example.com',
                'phone' => '9876543212',
                'gender' => 'male',
                'hospital_id' => 1,
                'specialty_ids' => json_encode([4]),
                'service_ids' => json_encode([3]),
                'education_ids' => json_encode([3]),
                'consultation_price' => 900,
                'address' => 'Lucknow, India',
                'short_description' => 'Orthopedic surgeon specializing in joint replacement.',
                'text' => 'Dr. Amit Gupta is known for advanced orthopedic surgeries.',
                'bio' => 'MBBS, MS (Orthopedics). 12 years of surgical experience.',
                'rating' => 4.6,
                'featured' => 1,
                'profile_image' => 'upload/doctors/doctor3.jpg',
                'status' => 1,
            ],

        ];

        foreach ($doctors as $doctor) {

            DB::table('doctors')->insert([
                'first_name' => $doctor['first_name'],
                'middle_name' => $doctor['middle_name'],
                'last_name' => $doctor['last_name'],
                'slug' => Str::slug($doctor['first_name'].' '.$doctor['last_name']),
                'email' => $doctor['email'],
                'phone' => $doctor['phone'],
                'gender' => $doctor['gender'],
                'hospital_id' => $doctor['hospital_id'],
                'specialty_ids' => $doctor['specialty_ids'],
                'service_ids' => $doctor['service_ids'],
                'education_ids' => $doctor['education_ids'],
                'consultation_price' => $doctor['consultation_price'],
                'address' => $doctor['address'],
                'short_description' => $doctor['short_description'],
                'text' => $doctor['text'],
                'bio' => $doctor['bio'],
                'rating' => $doctor['rating'],
                'featured' => $doctor['featured'],
                'profile_image' => $doctor['profile_image'],

            ]);

        }
    }
}
