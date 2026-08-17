<?php

namespace Database\Factories;

use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'name' => $this->faker->name(),
        'phone' => $this->faker->phoneNumber(),
        'pain_area' => $this->faker->randomElement(['Neck Stiffness', 'Heel Pain', 'Trigger Finger']),
        'status' => $this->faker->randomElement(['pending', 'called', 'converted', 'cancelled']),
    ];
}
}
