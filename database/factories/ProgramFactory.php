<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\ProgramCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    protected $model = Program::class;

    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'program_category_id' => ProgramCategory::factory(),
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'summary' => fake()->paragraph(),
            'image' => '/images/cause-education.jpg',
            'show_breadcrumb_banner' => true,
            'breadcrumb_banner_image' => '/images/cause-education.jpg',
            'breadcrumb_banner_title' => null,
            'breadcrumb_banner_subtitle' => null,
            'breadcrumb_banner_overlay' => 'dark',
            'icon' => fake()->randomElement(['montessori', 'pbl', 'inclusive', 'sports', 'hrd']),
            'badge' => fake()->word(),
            'color' => fake()->randomElement(['orange', 'green']),
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
