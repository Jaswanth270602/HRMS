<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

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
            'user_id' => User::factory(),
            'employee_code' => 'EMP' . fake()->unique()->numberBetween(1000, 9999),
            'department' => fake()->randomElement(['Technology', 'Human Resources', 'Finance', 'Marketing', 'Operations']),
            'joining_date' => fake()->dateTimeBetween('-2 years', 'now'),
        ];
    }
}
