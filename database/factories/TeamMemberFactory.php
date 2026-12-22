<?php

namespace Database\Factories;

use App\Models\TeamCategory;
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
            'designation' => fake()->randomElement(['Chairperson', 'Director', 'Patron', 'Founding member']),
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

    public function inCategory(TeamCategory $category): static
    {
        return $this->afterCreating(function (TeamMember $member) use ($category): void {
            $member->teamCategories()->syncWithoutDetaching([$category->id]);
        });
    }

    public function patron(): static
    {
        return $this->state(fn () => [
            'designation' => 'Patron',
        ])->afterCreating(function (TeamMember $member): void {
            $category = TeamCategory::firstOrCreate(
                ['slug' => 'patrons'],
                ['name' => 'Patrons', 'sort_order' => 1, 'is_active' => true]
            );
            $member->teamCategories()->syncWithoutDetaching([$category->id]);
        });
    }

    public function boardMember(): static
    {
        return $this->state(fn () => [
            'designation' => 'Director',
        ])->afterCreating(function (TeamMember $member): void {
            $category = TeamCategory::firstOrCreate(
                ['slug' => 'board-members'],
                ['name' => 'Board Members', 'sort_order' => 2, 'is_active' => true]
            );
            $member->teamCategories()->syncWithoutDetaching([$category->id]);
        });
    }

    public function foundingMember(): static
    {
        return $this->state(fn () => [
            'designation' => 'Founding member',
        ])->afterCreating(function (TeamMember $member): void {
            $category = TeamCategory::firstOrCreate(
                ['slug' => 'founding-members'],
                ['name' => 'Founding Members', 'sort_order' => 3, 'is_active' => true]
            );
            $member->teamCategories()->syncWithoutDetaching([$category->id]);
        });
    }
}
