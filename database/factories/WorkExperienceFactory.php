<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\WorkExperience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkExperience>
 */
class WorkExperienceFactory extends Factory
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
            'title' => fake()->randomElement(['Senior Consultant', 'Head of Department', 'Visiting Specialist', 'Registrar']),
            'organization' => fake()->company(),
            'start_year' => fake()->numberBetween(1990, 2015),
            'end_year' => fake()->numberBetween(2016, date('Y')),
            'description' => fake()->optional()->sentence(10),
            'status' => fake()->boolean(80),
        ];
    }
}
