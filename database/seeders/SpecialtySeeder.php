<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('doctor_specialty')->delete();
        DB::table('specialties')->delete();

        $specialties = [
            [
                'name' => 'Cardiology',
                'slug' => 'cardiology',
                'icon' => 'bi bi-heart-pulse',
                'color' => '#e74c3c',
                'text' => 'Heart and cardiovascular system treatments including heart disease, hypertension, and cardiac surgery.',
                'status' => 0,
            ],
            [
                'name' => 'Neurology',
                'slug' => 'neurology',
                'icon' => 'bi bi-brain',
                'color' => '#9b59b6',
                'text' => 'Brain and nervous system treatments including strokes, epilepsy, and neurodegenerative diseases.',
                'status' => 0,
            ],
            [
                'name' => 'Orthopedics',
                'slug' => 'orthopedics',
                'icon' => 'bi bi-person-walking',
                'color' => '#3498db',
                'text' => 'Bone and joint treatments including joint replacement, sports injuries, and spinal disorders.',
                'status' => 0,
            ],
            [
                'name' => 'Pediatrics',
                'slug' => 'pediatrics',
                'icon' => 'bi bi-emoji-smile',
                'color' => '#2ecc70',
                'text' => 'Medical care for infants, children, and adolescents including vaccinations and growth monitoring.',
                'status' => 0,
            ],
            [
                'name' => 'Dermatology',
                'slug' => 'dermatology',
                'icon' => 'bi bi-person-heart',
                'color' => '#f39c02',
                'text' => 'Skin, hair, and nail treatments including acne, eczema, and skin cancer screening.',
                'status' => 0,
            ],
            [
                'name' => 'Gynecology',
                'slug' => 'gynecology',
                'icon' => 'bi bi-gender-female',
                'color' => '#e90e63',
                'text' => "Women's health and reproductive system including pregnancy care and menstrual disorders.",
                'status' => 0,
            ],
            [
                'name' => 'Ophthalmology',
                'slug' => 'ophthalmology',
                'icon' => 'bi bi-eye',
                'color' => '#0abc9c',
                'text' => 'Eye care and vision health including cataract surgery, LASIK, and retinal treatments.',
                'status' => 0,
            ],
            [
                'name' => 'ENT',
                'slug' => 'ent',
                'icon' => 'bi bi-ear',
                'color' => '#95a5a6',
                'text' => 'Ear, nose, and throat treatments including hearing loss, sinus issues, and sleep apnea.',
                'status' => 0,
            ],
            [
                'name' => 'Psychiatry',
                'slug' => 'psychiatry',
                'icon' => 'bi bi-emoji-laughing',
                'color' => '#34495e',
                'text' => 'Mental health services including anxiety, depression, and behavioral therapy.',
                'status' => 0,
            ],
            [
                'name' => 'General Medicine',
                'slug' => 'general-medicine',
                'icon' => 'bi bi-activity',
                'color' => '#06a085',
                'text' => 'Primary healthcare and general medical consultations for adults.',
                'status' => 0,
            ],
            [
                'name' => 'Gastroenterology',
                'slug' => 'gastroenterology',
                'icon' => 'bi bi-cup-straw',
                'color' => '#d35400',
                'text' => 'Digestive system treatments including endoscopy, liver diseases, and gastrointestinal disorders.',
                'status' => 0,
            ],
            [
                'name' => 'Urology',
                'slug' => 'urology',
                'icon' => 'bi bi-droplet',
                'color' => '#8e44ad',
                'text' => 'Urinary tract and male reproductive health including kidney stones and prostate issues.',
                'status' => 0,
            ],
        ];

        foreach ($specialties as $index => $specialty) {
            DB::table('specialties')->insert([
                'id' => $index + 1,
                'name' => $specialty['name'],
                'slug' => $specialty['slug'],
                'icon' => $specialty['icon'],
                'color' => $specialty['color'],
                'text' => $specialty['text'],
                'status' => $specialty['status'],
            ]);
        }
    }
}
