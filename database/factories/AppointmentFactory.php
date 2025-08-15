<?php

namespace Database\Factories;

use App\Models\HealthcareProfessional;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = fake()->dateTimeBetween('+1 day', '+30 days');
        $endTime = clone $startTime;
        $endTime->modify('+1 hour');

        return [
            'user_id' => User::factory(),
            'healthcare_professional_id' => HealthcareProfessional::factory(),
            'appointment_start_time' => $startTime,
            'appointment_end_time' => $endTime,
            'status' => 'booked',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the appointment is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'appointment_start_time' => fake()->dateTimeBetween('-30 days', '-1 day'),
            'appointment_end_time' => function (array $attributes) {
                $endTime = clone $attributes['appointment_start_time'];
                return $endTime->modify('+1 hour');
            },
        ]);
    }

    /**
     * Indicate that the appointment is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancellation_reason' => fake()->sentence(),
        ]);
    }

    /**
     * Indicate that the appointment is in the past.
     */
    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'appointment_start_time' => fake()->dateTimeBetween('-30 days', '-1 day'),
            'appointment_end_time' => function (array $attributes) {
                $endTime = clone $attributes['appointment_start_time'];
                return $endTime->modify('+1 hour');
            },
        ]);
    }

    /**
     * Indicate that the appointment is in the future.
     */
    public function future(): static
    {
        return $this->state(fn (array $attributes) => [
            'appointment_start_time' => fake()->dateTimeBetween('+1 day', '+30 days'),
            'appointment_end_time' => function (array $attributes) {
                $endTime = clone $attributes['appointment_start_time'];
                return $endTime->modify('+1 hour');
            },
        ]);
    }
}