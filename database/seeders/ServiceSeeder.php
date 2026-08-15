<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('doctor_service')->delete();
        DB::table('services')->delete();

        $services = [
            ['name' => 'General Consultation', 'text' => 'Basic medical consultation for diagnosis and treatment advice.', 'status' => 1],
            ['name' => 'Heart Checkup', 'text' => 'Complete cardiovascular health examination.', 'status' => 1],
            ['name' => 'Child Health Checkup', 'text' => 'Routine health examination for children.', 'status' => 1],
            ['name' => 'Orthopedic Consultation', 'text' => 'Diagnosis and treatment for bone and joint problems.', 'status' => 1],
            ['name' => 'Joint Replacement Surgery', 'text' => 'Knee and hip replacement surgeries.', 'status' => 1],
            ['name' => 'Arthroscopy', 'text' => 'Minimally invasive joint surgery.', 'status' => 1],
            ['name' => 'Prenatal Care', 'text' => 'Comprehensive care during pregnancy.', 'status' => 1],
            ['name' => 'IVF Treatment', 'text' => 'Infertility treatment and IVF services.', 'status' => 1],
            ['name' => 'Stroke Treatment', 'text' => 'Emergency and rehabilitation care for stroke patients.', 'status' => 1],
            ['name' => 'Epilepsy Treatment', 'text' => 'Diagnosis and management of epilepsy.', 'status' => 1],
            ['name' => 'Skin Treatment', 'text' => 'Medical and cosmetic dermatology services.', 'status' => 1],
            ['name' => 'Laser Treatment', 'text' => 'Advanced laser procedures for skin and hair.', 'status' => 1],
            ['name' => 'Cataract Surgery', 'text' => 'Modern cataract removal and lens replacement.', 'status' => 1],
            ['name' => 'LASIK Eye Surgery', 'text' => 'Laser vision correction procedures.', 'status' => 1],
            ['name' => 'Diabetes Management', 'text' => 'Comprehensive diabetes care and education.', 'status' => 1],
            ['name' => 'Health Screening', 'text' => 'Preventive health checkup packages.', 'status' => 1],
        ];

        foreach ($services as $index => $service) {
            DB::table('services')->insert([
                'id' => $index + 1,
                'name' => $service['name'],
                'text' => $service['text'],
                'status' => $service['status'],
            ]);
        }
    }
}
