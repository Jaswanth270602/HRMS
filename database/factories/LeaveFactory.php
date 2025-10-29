<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Leave;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Leave>
 */
class LeaveFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('now', '+30 days');
        $endDate = (clone $startDate)->modify('+' . rand(0, 5) . ' days');
        $totalDays = Carbon::instance($startDate)->diffInDays($endDate) + 1;

        return [
            'user_id' => User::factory(),
            'leave_type' => fake()->randomElement(['casual', 'earned', 'sick']),
            'day_type' => 'full_day',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_days' => $totalDays,
            'reason' => fake()->sentence(10),
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
            'approved_by' => null,
            'admin_comments' => null,
            'approved_at' => null,
        ];
    }

    /**
     * Indicate that the leave is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Leave::STATUS_PENDING,
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }

    /**
     * Indicate that the leave is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Leave::STATUS_APPROVED,
            'approved_by' => User::factory(),
            'approved_at' => now(),
        ]);
    }

    /**
     * Indicate that the leave is a half-day leave.
     */
    public function halfDay(): static
    {
        return $this->state(fn (array $attributes) => [
            'day_type' => Leave::DAY_HALF,
            'total_days' => 0.5,
            'end_date' => $attributes['start_date'],
        ]);
    }
}
