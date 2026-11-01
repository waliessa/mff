<?php

namespace Database\Factories;

use App\Models\Download;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Download>
 */
class DownloadFactory extends Factory
{
    protected $model = Download::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = array_keys(Download::categoryOptions());
        $category = fake()->randomElement($categories);
        $title = match ($category) {
            Download::CATEGORY_ADMISSION => 'Student Admission Application Form '.fake()->numberBetween(2025, 2027),
            Download::CATEGORY_JOB => fake()->jobTitle().' Employment Application Form',
            Download::CATEGORY_ACADEMIC => fake()->words(3, true).' Student Form',
            Download::CATEGORY_PROCUREMENT => 'Tender Document: '.fake()->words(3, true),
            Download::CATEGORY_CIRCULAR => 'Official Circular: '.fake()->sentence(4),
            default => fake()->sentence(3).' Document',
        };

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(4),
            'category' => $category,
            'description' => fake()->paragraph(2),
            'file_path' => 'downloads/'.Str::slug($title).'.pdf',
            'file_name' => Str::slug($title).'.pdf',
            'file_size' => fake()->numberBetween(45000, 4500000),
            'file_extension' => 'pdf',
            'version' => '2026–2027',
            'download_count' => fake()->numberBetween(0, 250),
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }

    public function admissionForm(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => Download::CATEGORY_ADMISSION,
            'title' => 'Student Admission Application Form 2026–2027',
            'is_featured' => true,
        ]);
    }

    public function jobForm(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => Download::CATEGORY_JOB,
            'title' => 'Standard Employment Application Form (Teaching & Allied Health)',
            'is_featured' => true,
        ]);
    }

    public function academicForm(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => Download::CATEGORY_ACADEMIC,
            'title' => 'Student Leave & Medical Absence Form',
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
