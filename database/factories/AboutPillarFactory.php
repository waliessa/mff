<?php

namespace Database\Factories;

use App\Models\AboutPillar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AboutPillar>
 */
class AboutPillarFactory extends Factory
{
    protected $model = AboutPillar::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['vision', 'mission', 'core_values', 'custom']),
            'title' => fake()->words(2, true),
            'description' => fake()->paragraph(),
            'badge' => fake()->sentence(3),
            'icon' => 'heroicon-o-sparkles',
            'items' => [fake()->word(), fake()->word(), fake()->word()],
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
