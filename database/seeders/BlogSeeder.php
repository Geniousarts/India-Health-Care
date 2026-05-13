<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [

            [
                'blogcat_id' => 1,
                'popular' => 1,
                'user_id' => 1,
                'post_title' => '10 Daily Habits for a Healthy Heart',
                'post_image' => 'upload/blog/heart-health.jpg',
                'short_descp' => 'Simple daily habits that can improve your heart health.',
                'long_descp' => 'Maintaining a healthy heart requires consistent lifestyle habits including regular exercise, balanced nutrition, proper sleep, and stress management.',
                'post_tags' => 'heart health,exercise,healthy lifestyle',
                'status' => 1,
            ],

            [
                'blogcat_id' => 4,
                'popular' => 0,
                'user_id' => 1,
                'post_title' => 'Best Foods for Boosting Your Immunity',
                'post_image' => 'upload/blog/immunity-food.jpg',
                'short_descp' => 'Nutrition plays an important role in strengthening the immune system.',
                'long_descp' => 'Foods rich in vitamins C, D, zinc, and antioxidants can significantly enhance your immune defense against infections.',
                'post_tags' => 'nutrition,healthy lifestyle',
                'status' => 1,
            ],

            [
                'blogcat_id' => 6,
                'popular' => 1,
                'user_id' => 1,
                'post_title' => 'Understanding Diabetes: Symptoms and Prevention',
                'post_image' => 'upload/blog/diabetes-awareness.jpg',
                'short_descp' => 'Learn about early signs of diabetes and how to prevent it.',
                'long_descp' => 'Diabetes is a chronic condition affecting millions worldwide. Early detection and lifestyle changes are essential for managing and preventing complications.',
                'post_tags' => 'diabetes,preventive health',
                'status' => 1,
            ],

            [
                'blogcat_id' => 5,
                'popular' => 0,
                'user_id' => 1,
                'post_title' => 'How Stress Affects Your Mental Health',
                'post_image' => 'upload/blog/stress-health.jpg',
                'short_descp' => 'Chronic stress can lead to mental and physical health problems.',
                'long_descp' => 'Stress management techniques like meditation, exercise, and proper sleep can significantly improve mental well-being.',
                'post_tags' => 'mental wellness,healthy lifestyle',
                'status' => 1,
            ],

            [
                'blogcat_id' => 2,
                'popular' => 0,
                'user_id' => 1,
                'post_title' => 'Latest Advances in Medical Technology',
                'post_image' => 'upload/blog/medical-tech.jpg',
                'short_descp' => 'Modern hospitals are adopting advanced technology for better patient care.',
                'long_descp' => 'From robotic surgery to AI-based diagnostics, medical technology is transforming the healthcare industry.',
                'post_tags' => 'medical news,hospital care',
                'status' => 1,
            ],

        ];

        foreach ($blogs as $blog) {

            DB::table('blogs')->insert([
                'blogcat_id' => $blog['blogcat_id'],
                'popular' => $blog['popular'],
                'user_id' => $blog['user_id'],
                'post_title' => $blog['post_title'],
                'post_slug' => Str::slug($blog['post_title']),
                'post_image' => $blog['post_image'] ?? 'upload/blog/default.jpg',
                'short_descp' => $blog['short_descp'],
                'long_descp' => $blog['long_descp'],
                'post_tags' => $blog['post_tags'],
                'status' => $blog['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        }
    }
}
