<?php

namespace Database\Factories;

use App\Models\AnnualReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnnualReport>
 */
class AnnualReportFactory extends Factory
{
    protected $model = AnnualReport::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'year' => (string) fake()->numberBetween(2020, 2026),
            'title' => fake()->randomElement([
                'Expansion into new markets and enhanced customer engagement',
                'Launch of innovative product line and sustainability initiatives',
                'Record revenue growth and increased employee satisfaction',
                'Strengthening partnerships and community outreach programs',
                'Investment in technology and digital transformation',
                'Inclusive education scale-up and therapy center expansion',
            ]),
            'description' => fake()->optional(0.5)->paragraph(),
            'category' => fake()->randomElement(['Annual Report', 'Governance Framework', 'Financial Audit']),
            'file' => null,
            'external_url' => null,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
