<?php

namespace Database\Factories;

use App\Models\DonationSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DonationSetting>
 */
class DonationSettingFactory extends Factory
{
    protected $model = DonationSetting::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return DonationSetting::defaults();
    }
}
