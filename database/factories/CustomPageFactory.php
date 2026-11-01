<?php

namespace Database\Factories;

use App\Models\CustomPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomPage>
 */
class CustomPageFactory extends Factory
{
    protected $model = CustomPage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'slug' => null,
            'subtitle' => fake()->sentence(10),
            'content' => '<p>'.fake()->paragraph(3).'</p><p>'.fake()->paragraph(4).'</p>',
            'template' => fake()->randomElement(['full-page', 'left-sidebar', 'right-sidebar']),
            'sidebar_content' => '<p>'.fake()->paragraph(2).'</p>',
            'sidebar_widgets' => ['quick_links', 'contact_card'],
            'image' => null,
            'breadcrumb_image' => null,
            'file_attachment' => null,
            'file_attachment_label' => 'Download Attachment',
            'appended_components' => ['impact_metrics', 'newsletter'],
            'meta_title' => null,
            'meta_description' => null,
            'is_published' => true,
            'published_at' => now(),
            'sort_order' => 0,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => [
            'is_published' => false,
        ]);
    }

    public function fullPage(): static
    {
        return $this->state(fn () => [
            'template' => 'full-page',
        ]);
    }

    public function leftSidebar(): static
    {
        return $this->state(fn () => [
            'template' => 'left-sidebar',
        ]);
    }

    public function rightSidebar(): static
    {
        return $this->state(fn () => [
            'template' => 'right-sidebar',
        ]);
    }
}
