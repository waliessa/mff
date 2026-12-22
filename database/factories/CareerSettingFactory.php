<?php

namespace Database\Factories;

use App\Models\CareerSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CareerSetting>
 */
class CareerSettingFactory extends Factory
{
    protected $model = CareerSetting::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return CareerSetting::defaults();
    }
}
