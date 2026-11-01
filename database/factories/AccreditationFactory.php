<?php

namespace Database\Factories;

use App\Models\Accreditation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Accreditation>
 */
class AccreditationFactory extends Factory
{
    protected $model = Accreditation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'acronym' => strtoupper(fake()->lexify('???')),
            'badge' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'logo' => null,
            'website_url' => fake()->url(),
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
