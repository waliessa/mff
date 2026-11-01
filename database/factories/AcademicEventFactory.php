<?php

namespace Database\Factories;

use App\Models\AcademicEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @extends Factory<AcademicEvent>
 */
class AcademicEventFactory extends Factory
{
    protected $model = AcademicEvent::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);
        $startDate = Carbon::today()->addDays(fake()->numberBetween(-30, 90));
        $isMultiDay = fake()->boolean(30);
        $endDate = $isMultiDay ? (clone $startDate)->addDays(fake()->numberBetween(1, 5)) : null;

        $categories = [
            AcademicEvent::CATEGORY_ACADEMIC,
            AcademicEvent::CATEGORY_HOLIDAY,
            AcademicEvent::CATEGORY_EXAM,
            AcademicEvent::CATEGORY_SPORTS,
            AcademicEvent::CATEGORY_MEETING,
            AcademicEvent::CATEGORY_CELEBRATION,
            AcademicEvent::CATEGORY_ADMISSION,
        ];

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title) . '-' . Str::random(5),
            'category' => fake()->randomElement($categories),
            'description' => fake()->paragraph(),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate?->format('Y-m-d'),
            'is_all_day' => true,
            'start_time' => null,
            'end_time' => null,
            'location' => fake()->randomElement(['Main Campus', 'Auditorium', 'Sports Ground', 'ECD Center', null]),
            'target_audience' => fake()->randomElement(['All Students', 'Early Years', 'Primary & Secondary', 'Parents', null]),
            'badge_label' => null,
            'color' => null,
            'is_highlighted' => fake()->boolean(25),
            'attachment_path' => null,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function holiday(): static
    {
        return $this->state(fn () => [
            'category' => AcademicEvent::CATEGORY_HOLIDAY,
            'badge_label' => 'Holiday',
        ]);
    }

    public function exam(): static
    {
        return $this->state(fn () => [
            'category' => AcademicEvent::CATEGORY_EXAM,
            'badge_label' => 'Examination',
            'is_highlighted' => true,
        ]);
    }

    public function milestone(): static
    {
        return $this->state(fn () => [
            'category' => AcademicEvent::CATEGORY_ACADEMIC,
            'badge_label' => 'Academic Term',
            'is_highlighted' => true,
        ]);
    }
}
