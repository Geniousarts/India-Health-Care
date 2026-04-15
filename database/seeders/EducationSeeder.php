<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $educations = [

            [
                'doctor_id' => 1,
                'degree' => 'MBBS',
                'institution' => 'All India Institute of Medical Sciences (AIIMS)',
                'field_of_study' => 'Medicine',
                'year_completed' => 2008,
                'text' => 'Completed undergraduate medical training with distinction.',
                'status' => 1,
            ],

            [
                'doctor_id' => 1,
                'degree' => 'MD',
                'institution' => 'Delhi University',
                'field_of_study' => 'Cardiology',
                'year_completed' => 2012,
                'text' => 'Specialized training in cardiovascular diseases.',
                'status' => 1,
            ],

            [
                'doctor_id' => 2,
                'degree' => 'MBBS',
                'institution' => 'King George Medical University',
                'field_of_study' => 'Medicine',
                'year_completed' => 2010,
                'text' => 'Medical education with focus on pediatrics.',
                'status' => 1,
            ],

            [
                'doctor_id' => 2,
                'degree' => 'MD',
                'institution' => 'PGIMER Chandigarh',
                'field_of_study' => 'Pediatrics',
                'year_completed' => 2014,
                'text' => 'Advanced specialization in child healthcare.',
                'status' => 1,
            ],

            [
                'doctor_id' => 3,
                'degree' => 'MBBS',
                'institution' => 'Banaras Hindu University',
                'field_of_study' => 'Medicine',
                'year_completed' => 2009,
                'text' => 'Undergraduate medical training.',
                'status' => 1,
            ],

            [
                'doctor_id' => 3,
                'degree' => 'MS',
                'institution' => 'Armed Forces Medical College',
                'field_of_study' => 'Orthopedics',
                'year_completed' => 2013,
                'text' => 'Specialized training in orthopedic surgery.',
                'status' => 1,
            ],

        ];

        DB::table('educations')->insert($educations);
    }
}
