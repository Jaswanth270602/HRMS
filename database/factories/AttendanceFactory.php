<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-30 days', 'now');
        $clockIn = Carbon::instance($date)->setTime(9, rand(0, 30), 0);
        $clockOut = (clone $clockIn)->addHours(rand(8, 10));

        return [
            'user_id' => User::factory(),
            'date' => $date,
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'status' => fake()->randomElement(['present', 'half_day']),
            'hours_worked' => $clockIn->diffInHours($clockOut),
        ];
    }

    /**
     * Indicate that the attendance is for today.
     */
    public function today(): static
    {
        return $this->state(fn (array $attributes) => [
            'date' => Carbon::today(),
        ]);
    }

    /**
     * Indicate that the user hasn't clocked out yet.
     */
    public function notClockedOut(): static
    {
        return $this->state(fn (array $attributes) => [
            'clock_out' => null,
            'hours_worked' => null,
        ]);
    }
}
