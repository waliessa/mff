<?php

namespace Database\Factories;

use App\Models\AchievementAward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AchievementAward>
 */
class AchievementAwardFactory extends Factory
{
    protected $model = AchievementAward::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                'YES Youth Exchange & Study Program Selection',
                'Provincial Inclusive Sports Championship',
                'Best Special Education Model Award',
                'Annual Academic Excellence Ceremony',
                'Maria Montessori Early Years Certification',
            ]),
            'description' => fake()->paragraph(2),
            'image' => null,
            'date' => fake()->optional(0.7)->date(),
            'category' => fake()->randomElement(['Academic', 'Sports', 'Exchange Program', 'Award Ceremony', 'Community']),
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
