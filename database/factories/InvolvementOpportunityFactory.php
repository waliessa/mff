<?php

namespace Database\Factories;

use App\Models\InvolvementOpportunity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InvolvementOpportunity>
 */
class InvolvementOpportunityFactory extends Factory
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
            'description' => fake()->sentence(8),
            'icon' => fake()->randomElement(['heart', 'users', 'briefcase', 'handshake']),
            'theme_style' => fake()->randomElement(['orange_solid', 'orange_soft', 'green_soft', 'amber_soft']),
            'bullet_points' => [
                fake()->words(2, true),
                fake()->words(2, true),
                fake()->words(2, true),
            ],
            'button_label' => 'Learn more',
            'button_url' => fake()->randomElement(['#donate', '#contact']),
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
