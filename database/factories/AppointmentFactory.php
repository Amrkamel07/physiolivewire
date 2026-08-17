<?php

namespace Database\Factories;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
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
    return [
        'patient_id' => \App\Models\Patient::inRandomOrder()->first()?->id ?? \App\Models\Patient::factory(),
        'transaction_id' => \App\Models\Transaction::inRandomOrder()->first()?->id,
        'appointment_date' => $this->faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d H:i:s'),
        'amount' => $this->faker->randomElement([150, 200, 300, 500]),
        // These MUST match your enum exactly: reserved, confirmed, attended, completed, cancelled
        'status' => $this->faker->randomElement(['reserved', 'confirmed', 'attended', 'completed', 'cancelled']),
    ];
}
}
