<?php

namespace Database\Factories;

use App\Models\OrganogramNode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganogramNode>
 */
class OrganogramNodeFactory extends Factory
{
    protected $model = OrganogramNode::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tier' => fake()->randomElement([1, 2, 3, 4, 5]),
            'tier_name' => null,
            'role' => fake()->randomElement(['Patron', 'Board of Director', 'CEO', 'HR', 'Academics', 'Admin', 'Finance', 'IT']),
            'name' => fake()->name(),
            'subtitle' => fake()->optional(0.4)->jobTitle(),
            'avatar' => null,
            'parent_id' => null,
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    public function patron(): static
    {
        return $this->state(fn (array $attributes) => [
            'tier' => OrganogramNode::TIER_PATRONS,
            'role' => 'Patron',
        ]);
    }

    public function bod(): static
    {
        return $this->state(fn (array $attributes) => [
            'tier' => OrganogramNode::TIER_BOD,
            'role' => 'Board of Director',
        ]);
    }

    public function ceo(): static
    {
        return $this->state(fn (array $attributes) => [
            'tier' => OrganogramNode::TIER_CEO,
            'role' => 'CEO',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
