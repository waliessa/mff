<?php

namespace Database\Seeders;

use App\Models\DonationSetting;
use Illuminate\Database\Seeder;

class DonationSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting = DonationSetting::first();
        if ($setting) {
            $setting->update(DonationSetting::defaults());
        } else {
            DonationSetting::create(DonationSetting::defaults());
        }
    }
}
