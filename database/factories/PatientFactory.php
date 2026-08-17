<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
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
        'medical_condition' => $this->faker->randomElement(['Post-ACL Surgery', 'Herniated Disc', 'Frozen Shoulder', 'Sciatica', 'Tennis Elbow']),
        'total_sessions' => $this->faker->numberBetween(5, 20),
        'completed_sessions' => $this->faker->numberBetween(0, 5),
        'age' => $this->faker->numberBetween(18, 75),
        'body_part' => $this->faker->randomElement(['Knee', 'Lower Back', 'Shoulder', 'Spine', 'Wrist']),
    ];
}
}
