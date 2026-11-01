<?php

namespace Database\Factories;

use App\Models\LatestInsight;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LatestInsight>
 */
class LatestInsightFactory extends Factory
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
            'video_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
            'duration' => fake()->randomElement(['3:05', '4:23', '3:38', '6:58', '5:14']),
            'thumbnail' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=640&q=80',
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
