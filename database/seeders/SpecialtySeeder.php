<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {
        $specialties = [
            [
                'category_id' => 1,
                'name' => 'Cardiology',
                'icon' => 'fa fa-heartbeat',
                'color' => '#ff4d4f',
                'text' => 'Heart and cardiovascular system treatments.',
            ],
            [
                'category_id' => 1,
                'name' => 'Neurology',
                'icon' => 'fa fa-brain',
                'color' => '#722ed1',
                'text' => 'Brain and nervous system treatments.',
            ],
            [
                'category_id' => 1,
                'name' => 'Orthopedics',
                'icon' => 'fa fa-bone',
                'color' => '#13c2c2',
                'text' => 'Bone and joint related treatments.',
            ],
            [
                'category_id' => 1,
                'name' => 'Pediatrics',
                'icon' => 'fa fa-child',
                'color' => '#52c41a',
                'text' => 'Medical care for infants and children.',
            ],
            [
                'category_id' => 1,
                'name' => 'Dermatology',
                'icon' => 'fa fa-user-md',
                'color' => '#faad14',
                'text' => 'Skin related treatments and care.',
            ],
            [
                'category_id' => 1,
                'name' => 'Gynecology',
                'icon' => 'fa fa-female',
                'color' => '#eb2f96',
                'text' => 'Women health and reproductive system.',
            ],
        ];

        foreach ($specialties as $specialty) {
            DB::table('specialties')->insert([
                'category_id' => $specialty['category_id'],
                'name' => $specialty['name'],
                'slug' => Str::slug($specialty['name']),
                'icon' => $specialty['icon'],
                'color' => $specialty['color'],
                'text' => $specialty['text'],
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
