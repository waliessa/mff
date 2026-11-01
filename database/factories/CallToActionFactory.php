<?php

namespace Database\Factories;

use App\Models\CallToAction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CallToAction>
 */
class CallToActionFactory extends Factory
{
    protected $model = CallToAction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'badge_text' => fake()->words(2, true),
            'heading' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'primary_button_text' => fake()->words(2, true),
            'primary_button_url' => '/#involved',
            'secondary_button_text' => fake()->words(2, true),
            'secondary_button_url' => '/#contact',
            'background_style' => 'mff_gradient',
            'display_pages' => ['about', 'home'],
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
