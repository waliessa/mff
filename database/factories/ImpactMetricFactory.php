<?php

namespace Database\Factories;

use App\Models\ImpactMetric;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ImpactMetric>
 */
class ImpactMetricFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(2, true),
            'value' => fake()->randomElement(['500+', '250+', '50+', '15+', '95%', '3', '100%']),
            'description' => fake()->sentence(5),
            'icon' => fake()->randomElement(['users', 'certificate', 'heart', 'award', 'trending-up', 'map-pin']),
            'color' => fake()->randomElement(['orange', 'green']),
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
