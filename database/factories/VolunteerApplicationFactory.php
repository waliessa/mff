<?php

namespace Database\Factories;

use App\Models\VolunteerApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerApplication>
 */
class VolunteerApplicationFactory extends Factory
{
    protected $model = VolunteerApplication::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+92 300 1234567',
            'city' => 'Gilgit',
            'preferred_role' => 'Classroom support',
            'availability' => 'Weekdays',
            'hours_per_week' => '4-8 hours',
            'motivation' => fake()->paragraph(),
            'status' => 'pending',
            'notes' => null,
        ];
    }
}
