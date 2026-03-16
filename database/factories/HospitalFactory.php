<?php

namespace Database\Factories;

use App\Models\Hospital;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HospitalFactory extends Factory
{
    protected $model = Hospital::class;

    // Optional static store like UserFactory uses for password pattern reference
    protected static ?string $dummy = null;

    public function definition(): array
    {
        $name = fake()->unique()->company().' Hospital';
        $specialties = fake()->randomElements([
            'Cardiology','Neurology','Orthopedics','Oncology','Pediatrics',
            'Dermatology','Gynecology','ENT','Urology','Gastroenterology'
        ], fake()->numberBetween(2,5));
        $facilities = fake()->randomElements([
            'ICU','NICU','PICU','Emergency','Dialysis','MRI','CT Scan',
            'Pathology','Pharmacy','Ambulance','Blood Bank'
        ], fake()->numberBetween(3,7));
        $locations = fake()->randomElements([
            'Ahmedabad','Surat','Vadodara','Rajkot','Gandhinagar',
            'Mumbai','Pune','Delhi','Bengaluru','Chennai'
        ], fake()->numberBetween(1,3));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::random(6),
            'phone' => fake()->optional()->numerify('9#########'),
            'email' => '',
            'address' => fake()->optional()->address(),
            'location_ids' => implode(',', $locations),
            'year_established' => fake()->optional()->year(),
            'number_of_beds' => fake()->optional()->numberBetween(20, 800),
            'facilities_ids' => json_encode($facilities),
            'specialty_ids' => implode(',', $specialties),
            'short_description' => fake()->optional()->sentence(12),
            'logo' => fake()->optional()->imageUrl(200, 200, 'hospital', true, 'logo'),
            'small_image' => fake()->optional()->imageUrl(200, 200, 'hospital', true, 'small_image'),
            'image' => fake()->optional()->imageUrl(200, 200, 'hospital', true, 'image'),
            'text' => fake()->optional()->paragraphs(3, true),
            'rating' => fake()->randomFloat(1, 3.0, 5.0),
            'featured' => fake()->boolean(15),
            'status' => fake()->boolean(80),
            // Keeping timestamps explicit is optional; Laravel will fill if omitted
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    // Example state to mark as featured
    public function featured(): static
    {
        return $this->state(fn () => ['featured' => true]);
    }

    // Example state to set active status
    public function active(): static
    {
        return $this->state(fn () => ['status' => true]);
    }
}

