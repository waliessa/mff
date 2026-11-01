<?php

namespace Database\Factories;

use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PostCategory>
 */
class PostCategoryFactory extends Factory
{
    protected $model = PostCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->randomElement([
            'Inclusive Education',
            'Community Outreach',
            'Academic Excellence',
            'Special Education & Therapy',
            'Student Life & Sports',
            'Staff Capacity Building',
        ]);

        return [
            'title' => $title,
            'slug' => null,
            'subtitle' => fake()->sentence(8),
            'description' => fake()->paragraph(3),
            'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80',
            'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
            'date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }
}
