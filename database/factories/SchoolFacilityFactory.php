<?php

namespace Database\Factories;

use App\Models\SchoolFacility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SchoolFacility>
 */
class SchoolFacilityFactory extends Factory
{
    protected $model = SchoolFacility::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->randomElement([
            'Sensory & Physical Rehabilitation Gymnasium',
            'Montessori Early Childhood Activity Wings',
            'Inclusive Computer & Digital Literacy Lab',
            'Science & STEM Discovery Laboratory',
            'Creative Arts, Crafts & Expression Studio',
            'Inclusive Sports Arena & Play Complex',
            'Speech, Hearing & Language Therapy Suites',
            'Audio-Visual Resource Library & Reading Corner',
            'Water Purification & Solar Energy Utility Plant',
        ]);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => '<p>'.fake()->paragraph(3).'</p><p>'.fake()->paragraph(2).'</p>',
            'image' => null,
            'images' => null,
            'category' => fake()->randomElement([
                'Academic & Early Learning',
                'Special Needs & Therapy',
                'Sports & Physical Health',
                'Science & Digital Technology',
                'Arts & Recreation',
            ]),
            'is_featured' => fake()->boolean(60),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
