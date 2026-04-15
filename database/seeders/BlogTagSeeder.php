<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogTagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'heart health',
            'covid-19',
            'diabetes',
            'healthy lifestyle',
            'nutrition',
            'mental wellness',
            'exercise',
            'hospital care',
            'preventive health',
        ];

        foreach ($tags as $tag) {
            DB::table('blogtags')->insert([
                'tag_name' => $tag,
                'tag_slug' => Str::slug($tag),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
