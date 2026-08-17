<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipmentFactory extends Factory
{
    protected $model = Equipment::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Massage Table', 'Resistance Bands', 'Exercise Ball', 
                'Heating Pad', 'Ultrasound Gel', 'TENS Unit'
            ]),
            'qty_good' => $this->faker->numberBetween(1, 10),
            'qty_repair' => $this->faker->numberBetween(0, 3),
            'qty_replace' => $this->faker->numberBetween(0, 2),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}