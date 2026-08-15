<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Education;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Education>
 */
class EducationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'doctor_id' => Doctor::factory(),
            'degree' => fake()->randomElement(['MBBS', 'MD', 'MS', 'DNB', 'BDS', 'DM']),
            'institution' => fake()->company().' University',
            'field_of_study' => fake()->optional()->word(),
            'year_completed' => fake()->numberBetween(1980, date('Y')),
            'text' => fake()->optional()->sentence(10),
            'status' => fake()->boolean(80),
        ];
    }
}
