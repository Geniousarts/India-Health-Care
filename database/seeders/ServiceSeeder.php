<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [

            [
                'name' => 'General Consultation',
                'text' => 'Basic medical consultation for diagnosis and treatment advice.',
                'status' => 0,
            ],
            [
                'name' => 'Heart Checkup',
                'text' => 'Complete cardiovascular health examination.',
                'status' => 0,
            ],
            [
                'name' => 'Child Health Checkup',
                'text' => 'Routine health examination for children.',
                'status' => 0,
            ],
            [
                'name' => 'Orthopedic Consultation',
                'text' => 'Diagnosis and treatment for bone and joint problems.',
                'status' => 0,
            ],
            [
                'name' => 'Skin Treatment',
                'text' => 'Medical treatment for skin related diseases.',
                'status' => 0,
            ],
            [
                'name' => 'Diabetes Management',
                'text' => 'Consultation and treatment for diabetes patients.',
                'status' => 0,
            ],
            [
                'name' => 'Blood Pressure Check',
                'text' => 'Monitoring and treatment for hypertension.',
                'status' => 0,
            ],
            [
                'name' => 'Health Screening',
                'text' => 'Comprehensive preventive health checkup.',
                'status' => 0,
            ],
            [
                'name' => 'Vaccination',
                'text' => 'Immunization services for children and adults.',
                'status' => 0,
            ],
            [
                'name' => 'Emergency Care',
                'text' => 'Immediate treatment for urgent medical conditions.',
                'status' => 0,
            ],

        ];

        DB::table('services')->insert($services);
    }
}
