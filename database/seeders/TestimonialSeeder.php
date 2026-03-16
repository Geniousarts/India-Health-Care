<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('testimonials')->insert([
            [
                'type' => 1,
                'name' => 'Rahul Sharma',
                'designation' => 'Patient',
                'image' => 'upload/testimonials/testimonial1.jpg',
                'social' => 'https://twitter.com/rahulsharma',
                'text' => 'The doctors were extremely professional and the hospital staff was very supportive. Highly recommended.',
                'status' => 1,
            ],
            [
                'type' => 1,
                'name' => 'Priya Verma',
                'designation' => 'Patient',
                'image' => 'upload/testimonials/testimonial2.jpg',
                'social' => 'https://linkedin.com/in/priyaverma',
                'text' => 'Great facilities and caring staff. My treatment experience was smooth and comfortable.',
                'status' => 1,
            ],
            [
                'type' => 1,
                'name' => 'Amit Gupta',
                'designation' => 'Business Owner',
                'image' => 'upload/testimonials/testimonial3.jpg',
                'social' => 'https://facebook.com/amitgupta',
                'text' => 'One of the best hospitals with modern equipment and excellent doctors.',
                'status' => 1,
            ],
            [
                'type' => 1,
                'name' => 'Sneha Kapoor',
                'designation' => 'Teacher',
                'image' => 'upload/testimonials/testimonial4.jpg',
                'social' => 'https://instagram.com/snehakapoor',
                'text' => 'The consultation and treatment were handled with great care. Thank you to the entire team.',
                'status' => 1,
            ],
        ]);
    }
}
