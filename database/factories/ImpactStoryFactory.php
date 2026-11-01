<?php

namespace Database\Factories;

use App\Models\ImpactStory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ImpactStory>
 */
class ImpactStoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'quote' => fake()->paragraph(2),
            'author_name' => fake()->name(),
            'author_role' => fake()->jobTitle(),
            'author_avatar' => null,
            'stats' => [
                ['value' => '100%', 'label' => 'Attendance Rate', 'color' => 'green'],
                ['value' => '85%', 'label' => 'Skill improvement', 'color' => 'teal'],
                ['value' => '85%', 'label' => 'Parent Satisfaction', 'color' => 'orange'],
                ['value' => '75%', 'label' => 'Continue education', 'color' => 'amber'],
            ],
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
