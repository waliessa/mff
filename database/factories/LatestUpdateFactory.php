<?php

namespace Database\Factories;

use App\Models\LatestUpdate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LatestUpdate>
 */
class LatestUpdateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'slug' => null,
            'category' => fake()->randomElement(['Achievement', 'Session', 'Workshop', 'Community']),
            'excerpt' => fake()->paragraph(2),
            'content' => '<p>'.fake()->paragraph(3).'</p><p>'.fake()->paragraph(3).'</p>',
            'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
            'event_date' => fake()->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            'location' => 'Gilgit, Pakistan',
            'button_label' => 'Read more',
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
