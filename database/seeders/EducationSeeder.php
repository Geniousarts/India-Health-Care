<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationSeeder extends Seeder
{
    /**
     * Seed a few education records for every doctor.
     */
    public function run(): void
    {
        $pool = [
            [
                'degree' => 'MBBS',
                'institution' => 'All India Institute of Medical Sciences (AIIMS)',
                'field_of_study' => 'Medicine',
                'year_completed' => 2008,
                'text' => 'Completed undergraduate medical training with distinction.',
            ],
            [
                'degree' => 'MD',
                'institution' => 'Delhi University',
                'field_of_study' => 'Cardiology',
                'year_completed' => 2012,
                'text' => 'Specialized training in cardiovascular diseases.',
            ],
            [
                'degree' => 'MD',
                'institution' => 'PGIMER Chandigarh',
                'field_of_study' => 'Pediatrics',
                'year_completed' => 2014,
                'text' => 'Advanced specialization in child healthcare.',
            ],
            [
                'degree' => 'MS',
                'institution' => 'Armed Forces Medical College',
                'field_of_study' => 'Orthopedics',
                'year_completed' => 2013,
                'text' => 'Specialized training in orthopedic surgery.',
            ],
            [
                'degree' => 'MD',
                'institution' => 'Christian Medical College Vellore',
                'field_of_study' => 'Dermatology',
                'year_completed' => 2015,
                'text' => 'Fellowship in clinical and cosmetic dermatology.',
            ],
            [
                'degree' => 'DNB',
                'institution' => 'National Board of Examinations',
                'field_of_study' => 'Neurology',
                'year_completed' => 2016,
                'text' => 'Board certification in neurology.',
            ],
            [
                'degree' => 'MS',
                'institution' => 'Grant Medical College Mumbai',
                'field_of_study' => 'Ophthalmology',
                'year_completed' => 2011,
                'text' => 'Residency in ophthalmology with focus on cataract surgery.',
            ],
            [
                'degree' => 'MD',
                'institution' => 'King George Medical University',
                'field_of_study' => 'Gynecology',
                'year_completed' => 2014,
                'text' => 'Specialized training in obstetrics and gynecology.',
            ],
            [
                'degree' => 'DM',
                'institution' => 'Sanjay Gandhi Postgraduate Institute',
                'field_of_study' => 'Gastroenterology',
                'year_completed' => 2018,
                'text' => 'Super-specialty training in gastroenterology and endoscopy.',
            ],
        ];

        DB::table('educations')->delete();

        $doctorIds = DB::table('doctors')->orderBy('id')->pluck('id')->all();

        foreach ($doctorIds as $index => $doctorId) {
            $first = $pool[($index * 2) % count($pool)];
            $second = $pool[($index * 2 + 1) % count($pool)];

            foreach ([$first, $second] as $education) {
                DB::table('educations')->insert([
                    'doctor_id' => $doctorId,
                    'degree' => $education['degree'],
                    'institution' => $education['institution'],
                    'field_of_study' => $education['field_of_study'],
                    'year_completed' => $education['year_completed'],
                    'text' => $education['text'],
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
