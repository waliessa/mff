<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    protected $model = ContactMessage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'subject' => fake()->randomElement([
                'General Inquiry',
                'Admissions & Enrollment',
                'Special Needs & Inclusive Support',
                'Donations & Sponsorship',
                'Volunteering & Careers',
                'Partnerships & CSR',
            ]),
            'message' => fake()->paragraphs(2, true),
            'status' => 'new',
            'is_read' => false,
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
            'status' => 'read',
        ]);
    }
}
