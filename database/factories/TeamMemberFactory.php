<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    protected $model = TeamMember::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->randomNumber(4),
            'category' => fake()->randomElement([
                TeamMember::CATEGORY_PATRONS,
                TeamMember::CATEGORY_BOARD,
                TeamMember::CATEGORY_FOUNDING,
            ]),
            'categories' => [TeamMember::CATEGORY_BOARD],
            'designation' => fake()->randomElement(['Chairperson', 'Director', 'Patron', 'Founding member']),
            'role_badges' => null,
            'department' => 'Governance',
            'photo' => null,
            'summary' => fake()->sentence(12),
            'bio' => '<p>'.fake()->paragraphs(3, true).'</p>',
            'qualifications' => 'Ph.D., Education Leadership',
            'email' => fake()->safeEmail(),
            'phone' => '+92-5811-455200',
            'linkedin_url' => 'https://linkedin.com/in/'.Str::slug($name),
            'twitter_url' => 'https://twitter.com/'.Str::slug($name),
            'website_url' => null,
            'expertise_areas' => ['Inclusive Education', 'Pedagogy', 'Community Development'],
            'achievements' => ['Pioneered inclusive early schooling', '20+ years of community service'],
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    public function patron(): static
    {
        return $this->state(fn () => [
            'category' => TeamMember::CATEGORY_PATRONS,
            'categories' => [TeamMember::CATEGORY_PATRONS],
            'designation' => 'Patron',
        ]);
    }

    public function boardMember(): static
    {
        return $this->state(fn () => [
            'category' => TeamMember::CATEGORY_BOARD,
            'categories' => [TeamMember::CATEGORY_BOARD],
            'designation' => 'Director',
        ]);
    }

    public function foundingMember(): static
    {
        return $this->state(fn () => [
            'category' => TeamMember::CATEGORY_FOUNDING,
            'categories' => [TeamMember::CATEGORY_FOUNDING],
            'designation' => 'Founding member',
        ]);
    }
}
