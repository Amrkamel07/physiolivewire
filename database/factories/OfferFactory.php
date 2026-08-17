<?php

namespace Database\Factories;

use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Offer>
 */
class OfferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = $this->faker->randomElement([500, 1000, 1500]);

        return [
            'title_ar' => $this->faker->randomElement(['خصم لفترة محدودة', 'باقة الـ 10 جلسات', 'عرض الكشف المجاني']),
            'title_en' => $this->faker->randomElement(['Limited Time Discount', '10 Session Bundle', 'Free Consultation Offer']),
            'description_ar' => $this->faker->realText(50),
            'description_en' => $this->faker->boolean(80) ? $this->faker->sentence() : null,
            'image' => null, // Since you have it in fillable but likely handle uploads separately
            'price' => $price,
            'discount_price' => $price - 100, // Matching your $fillable 'discount_price'
            'is_active' => $this->faker->boolean(90),
        ];
    }
}
