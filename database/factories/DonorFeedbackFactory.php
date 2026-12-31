<?php

namespace Database\Factories;

use App\Models\DonorFeedback;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DonorFeedback>
 */
class DonorFeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donor_name' => $this->faker->name(),
            'donor_email' => $this->faker->safeEmail(),
            'donation_amount' => $this->faker->randomElement([5000, 10000, 25000, 50000]),
            'currency' => 'PKR',
            'note' => 'Proud to support inclusive education and rehabilitation for children in Gilgit-Baltistan!',
            'post_amount' => true,
            'post_name' => true,
            'tribute_type' => null,
            'honoree_name' => null,
            'honoree_relationship' => null,
            'is_approved' => false,
            'is_read' => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_approved' => true,
            'is_read' => true,
        ]);
    }

    public function inHonorOf(string $honoree = 'Dr. Fatima', ?string $relationship = 'Mother'): static
    {
        return $this->state(fn (array $attributes): array => [
            'tribute_type' => 'honor',
            'honoree_name' => $honoree,
            'honoree_relationship' => $relationship,
        ]);
    }

    public function inMemoryOf(string $honoree = 'Abdul Karim', ?string $relationship = 'Father'): static
    {
        return $this->state(fn (array $attributes): array => [
            'tribute_type' => 'remember',
            'honoree_name' => $honoree,
            'honoree_relationship' => $relationship,
        ]);
    }
}
