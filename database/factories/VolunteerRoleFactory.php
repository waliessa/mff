<?php

namespace Database\Factories;

use App\Models\VolunteerRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerRole>
 */
class VolunteerRoleFactory extends Factory
{
    protected $model = VolunteerRole::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'badge' => fake()->randomElement(['Classroom', 'Rehabilitation', 'Outreach', 'Fundraising']),
            'icon' => 'heart',
            'description' => fake()->paragraph(),
            'color' => fake()->randomElement(['orange', 'green']),
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
