<?php

namespace Database\Factories;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryImage>
 */
class GalleryImageFactory extends Factory
{
    protected $model = GalleryImage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_category_id' => GalleryCategory::factory(),
            'title' => fake()->sentence(3),
            'caption' => fake()->paragraph(2),
            'image' => 'images/sample-gallery-'.fake()->numberBetween(1, 10).'.jpg',
            'alt_text' => fake()->sentence(4),
            'date_taken' => fake()->dateTimeBetween('-1 year', 'now'),
            'location' => 'MFF Campus, Jutial, Gilgit',
            'is_featured' => fake()->boolean(20),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }
}
