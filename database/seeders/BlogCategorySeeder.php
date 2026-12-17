<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Health Tips',
            'Medical News',
            'Patient Care',
            'Nutrition & Diet',
            'Mental Health',
            'Disease Awareness',
        ];

        foreach ($categories as $category) {
            DB::table('blogcategories')->insert([
                'category_name' => $category,
                'category_slug' => Str::slug($category),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
