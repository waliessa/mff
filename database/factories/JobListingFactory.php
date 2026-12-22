<?php

namespace Database\Factories;

use App\Models\JobListing;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<JobListing>
 */
class JobListingFactory extends Factory
{
    protected $model = JobListing::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Special Education Teacher',
            'Pediatric Speech & Language Pathologist',
            'Occupational Therapist',
            'Early Childhood Inclusive Educator',
            'Clinical Child Psychologist',
            'Senior Finance & Accounts Officer',
        ]);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'department' => fake()->randomElement(['Special Education', 'Rehabilitation & Therapies', 'Early Childhood Development', 'Administration & Operations']),
            'employment_type' => fake()->randomElement(['Full-time', 'Part-time', 'Contract']),
            'location' => 'Main Campus, Jutial Gilgit',
            'experience_level' => fake()->randomElement(['1-2 Years', '3+ Years', 'Fresh / Entry Level']),
            'salary_range' => 'Market Competitive',
            'positions_count' => fake()->numberBetween(1, 3),
            'description' => '<p>'.fake()->paragraphs(2, true).'</p>',
            'responsibilities' => '<ul><li>Provide individualized learning support.</li><li>Develop and track Individualized Education Plans (IEPs).</li><li>Collaborate with multidisciplinary therapy teams.</li></ul>',
            'requirements' => '<ul><li>Master’s or Bachelor’s degree in Special Education or relevant discipline.</li><li>Minimum 2 years of relevant teaching or therapy experience.</li><li>Strong commitment to inclusive child-centered learning.</li></ul>',
            'benefits' => 'Competitive compensation, institutional professional development, medical coverage, and collaborative work culture.',
            'how_to_apply' => 'Email your CV and cover letter to hro@mff.org.pk with the position title in the subject line.',
            'application_email' => 'hro@mff.org.pk',
            'attachment_form_url' => null,
            'posted_date' => now()->subDays(5)->toDateString(),
            'closing_date' => now()->addDays(20)->toDateString(),
            'is_active' => true,
            'is_featured' => false,
            'status' => 'open',
            'auto_archive_on_close' => true,
            'sort_order' => 0,
        ];
    }

    /**
     * Indicate that the job listing has expired/closed.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'posted_date' => now()->subMonths(2)->toDateString(),
            'closing_date' => now()->subDays(10)->toDateString(),
            'status' => 'closed',
        ]);
    }

    /**
     * Indicate that the job is explicitly marked archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'posted_date' => now()->subMonths(3)->toDateString(),
            'closing_date' => now()->subMonth()->toDateString(),
            'status' => 'archived',
        ]);
    }
}
