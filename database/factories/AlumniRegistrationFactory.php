<?php

namespace Database\Factories;

use App\Models\AlumniRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AlumniRegistration>
 */
class AlumniRegistrationFactory extends Factory
{
    protected $model = AlumniRegistration::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'age' => (string) fake()->numberBetween(18, 40),
            'gender' => fake()->randomElement(['Male', 'Female', 'Other']),
            'region' => fake()->randomElement(['Gilgit-Baltistan', 'Hunza', 'Nagar', 'Skardu', 'Islamabad']),
            'language' => fake()->randomElement(['Shina', 'Burushaski', 'Wakhi', 'Balti', 'Urdu']),
            'current_occupation' => fake()->jobTitle(),
            'graduation_year' => (string) fake()->numberBetween(2010, 2025),
            'current_city' => fake()->city(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'field' => fake()->randomElement(['Rehabilitation', 'Inclusive Education', 'Healthcare & Medicine', 'Engineering & Technology']),
            'volunteer_with_mff' => fake()->boolean(),
            'publish_story_consent' => fake()->boolean(),
            'story' => fake()->paragraph(),
            'photo' => null,
            'status' => 'pending',
            'admin_notes' => null,
        ];
    }
}
