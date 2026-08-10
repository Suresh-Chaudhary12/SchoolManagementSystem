<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
          return [
            'gender' => fake()->randomElement(['male', 'female']),
            'dob' => fake()->date(),
            'address' => fake()->address(),
            'guardian_name' => fake()->name(),
            'guardian_contact' => fake()->phoneNumber(),
        ];
    }
}
