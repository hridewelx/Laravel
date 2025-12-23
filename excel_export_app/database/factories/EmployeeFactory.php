<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->jobTitle(),
            'office' => fake()->city(),
            'age' => fake()->numberBetween(20, 60),
            'start_date' => fake()->date(),
            'salary' => '$' . number_format(fake()->numberBetween(40000, 150000)),
        ];
    }
}
