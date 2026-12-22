<?php

namespace Database\Factories;

use App\Models\JobApplication;
use App\Models\JobListing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    protected $model = JobApplication::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'job_listing_id' => JobListing::factory(),
            'applicant_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('+92 3## #######'),
            'city' => fake()->city(),
            'current_position' => fake()->jobTitle(),
            'experience_years' => fake()->randomElement(['1-2 Years', '3-5 Years', '5+ Years']),
            'cover_letter' => fake()->paragraph(),
            'resume_path' => 'resumes/sample-cv.pdf',
            'status' => 'pending',
            'admin_notes' => null,
        ];
    }
}
