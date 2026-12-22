<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\ProgramDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramDetail>
 */
class ProgramDetailFactory extends Factory
{
    protected $model = ProgramDetail::class;

    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'title' => fake()->sentence(3),
            'subtitle' => fake()->sentence(4),
            'content' => fake()->paragraphs(2, true),
            'description_items' => null,
            'layout_style' => fake()->randomElement(['image_right', 'image_left', 'multi_image_grid']),
            'image' => '/images/cause-education.jpg',
            'images' => [
                '/images/cause-education.jpg',
                '/images/cause-health.jpg',
            ],
            'badges' => [
                ['label' => 'Cognitive', 'icon' => 'brain', 'color' => '#5F7425'],
                ['label' => 'Emotional', 'icon' => 'smile', 'color' => '#CB76ED'],
            ],
            'display_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
