<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $first = fake()->firstName();
        $last = fake()->lastName();

        return [
            'first_name' => $first,
            'middle_name' => '',
            'last_name' => $last,
            'slug' => Str::slug($first.' '.$last).'-'.Str::random(6),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('9#########'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'hospital_id' => Hospital::factory(),
            'consultation_price' => fake()->randomFloat(2, 100, 5000),
            'address' => fake()->optional()->address(),
            'short_description' => fake()->optional()->sentence(10),
            'text' => fake()->optional()->paragraphs(2, true),
            'bio' => fake()->optional()->paragraphs(2, true),
            'rating' => fake()->randomFloat(1, 0, 5),
            'featured' => fake()->boolean(15),
            'profile_image' => null,
            'status' => fake()->boolean(80),
        ];
    }
}
