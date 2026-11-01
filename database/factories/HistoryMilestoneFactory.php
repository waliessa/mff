<?php

namespace Database\Factories;

use App\Models\HistoryMilestone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HistoryMilestone>
 */
class HistoryMilestoneFactory extends Factory
{
    protected $model = HistoryMilestone::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'year' => (string) fake()->year(),
            'year_badge' => fake()->word(),
            'title' => fake()->sentence(4),
            'summary' => fake()->sentence(6),
            'body' => fake()->paragraph(),
            'key_achievement' => fake()->sentence(5),
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
