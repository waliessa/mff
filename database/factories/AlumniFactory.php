<?php

namespace Database\Factories;

use App\Models\Alumni;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alumni>
 */
class AlumniFactory extends Factory
{
    protected $model = Alumni::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'photo' => null,
            'profession' => fake()->jobTitle(),
            'institution' => fake()->company(),
            'batch' => 'Class of '.fake()->numberBetween(2010, 2025),
            'story' => fake()->paragraph(3),
            'is_featured' => fake()->boolean(20),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }
}
