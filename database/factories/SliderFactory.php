<?php

namespace Database\Factories;

use App\Models\Slider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Slider>
 */
class SliderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'badge' => fake()->randomElement(['Empowering Every Child', 'Inclusive Education', 'Special Needs & Rehabilitation', 'Community Impact']),
            'badge_icon' => fake()->randomElement(['heroicon-o-heart', 'heroicon-o-bolt', 'heroicon-o-user-group', 'heroicon-o-academic-cap']),
            'title' => fake()->sentence(6),
            'description' => fake()->paragraph(2),
            'image' => 'images/slider-1-bg.jpg',
            'overlay_style' => 'medium',
            'primary_button_label' => 'Donate Now',
            'primary_button_url' => '#donate',
            'secondary_button_label' => 'Learn more about our program',
            'secondary_button_url' => '#programs',
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the slider is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
