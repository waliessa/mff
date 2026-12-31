<?php

namespace Database\Factories;

use App\Enums\TrainingSection;
use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Training>
 */
class TrainingFactory extends Factory
{
    protected $model = Training::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'section' => TrainingSection::RecentMff,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'facilitator' => 'Ms. '.fake()->name(),
            'partner_or_institute' => null,
            'audience' => 'Primary and Middle Section teachers',
            'participant_name' => null,
            'period' => '2026',
            'remarks' => null,
            'summary' => fake()->sentence(12),
            'description' => '<p>'.fake()->paragraph(2).'</p>',
            'highlights' => null,
            'image' => null,
            'external_url' => null,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    public function recentMff(): static
    {
        return $this->state(fn (): array => [
            'section' => TrainingSection::RecentMff,
        ]);
    }

    public function recentPartner(): static
    {
        return $this->state(fn (): array => [
            'section' => TrainingSection::RecentPartner,
            'partner_or_institute' => 'AKU-EB & The Asia Foundation',
        ]);
    }

    public function longProgramme(): static
    {
        return $this->state(fn (): array => [
            'section' => TrainingSection::LongProgramme,
            'participant_name' => 'Ms. '.fake()->name(),
            'partner_or_institute' => 'ISOI',
            'period' => '2008-09',
            'remarks' => 'Also 3 months at MFM',
            'facilitator' => null,
            'audience' => null,
        ]);
    }

    public function isoiInternship(): static
    {
        return $this->state(fn (): array => [
            'section' => TrainingSection::IsoiInternship,
            'participant_name' => 'Ms. '.fake()->name(),
            'period' => 'Grade 3, 2008-09',
            'highlights' => [
                'Learned interactive classroom strategies and phonics.',
                'Built confidence working with diverse students.',
            ],
            'facilitator' => null,
            'audience' => null,
        ]);
    }

    public function earlyWorkshop(): static
    {
        return $this->state(fn (): array => [
            'section' => TrainingSection::EarlyWorkshop,
            'period' => '2009',
        ]);
    }

    public function onlineSession(): static
    {
        return $this->state(fn (): array => [
            'section' => TrainingSection::OnlineSession,
            'external_url' => 'https://example.org/training-session',
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (): array => [
            'is_featured' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'is_active' => false,
        ]);
    }
}
