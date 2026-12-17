<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VideoSeeder extends Seeder
{
    /**
     * Seed a couple of doctor videos (type = doctor) for every doctor.
     */
    public function run(): void
    {
        $pool = [
            [
                'title' => 'Ask the Doctor - Heart Health Basics',
                'url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw',
            ],
            [
                'title' => 'Understanding Vaccinations for Children',
                'url' => 'https://www.youtube.com/watch?v=9bZkp7q19f0',
            ],
            [
                'title' => 'Joint Pain? When to See an Orthopedic Surgeon',
                'url' => 'https://www.youtube.com/watch?v=kXYiU_JCYtU',
            ],
            [
                'title' => 'Skin Care Tips from a Dermatologist',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'title' => 'Eye Health and Cataract Surgery Explained',
                'url' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
            ],
        ];

        DB::table('videos')->where('type', 'doctor')->delete();

        $doctorIds = DB::table('doctors')->orderBy('id')->pluck('id')->all();

        foreach ($doctorIds as $index => $doctorId) {
            $video = $pool[$index % count($pool)];

            DB::table('videos')->insert([
                'title' => $video['title'],
                'url' => $video['url'],
                'type' => 'doctor',
                'type_id' => $doctorId,
                'status' => 1,
            ]);
        }
    }
}
