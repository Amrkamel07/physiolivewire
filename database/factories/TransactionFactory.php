<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
{
    return [
        'type' => $this->faker->randomElement(['revenue', 'expense']),
        'amount' => $this->faker->randomFloat(2, 10, 5000),
        'category' => $this->faker->word(),
        'notes' => $this->faker->sentence(),
        // Use a hard-coded time that is guaranteed to be valid in any timezone
        'created_at' => now()->subMinutes(rand(1, 10000))->format('Y-m-d H:i:s'),
        'updated_at' => now()->format('Y-m-d H:i:s'),
    ];
}
}
