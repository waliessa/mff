<?php

namespace Database\Seeders;

use App\Models\ImpactMetric;
use Illuminate\Database\Seeder;

class ImpactMetricSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $metrics = [
            [
                'title' => 'Students Served',
                'value' => '500+',
                'description' => 'Children receiving quality education',
                'icon' => 'users',
                'color' => 'orange',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Graduates',
                'value' => '250+',
                'description' => 'Successfully completed Programs',
                'icon' => 'certificate',
                'color' => 'green',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Special Needs',
                'value' => '50+',
                'description' => 'Inclusive education support',
                'icon' => 'heart',
                'color' => 'orange',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Years of Excellence',
                'value' => '15+',
                'description' => 'Serving the community since 2008',
                'icon' => 'award',
                'color' => 'green',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Success Rate',
                'value' => '95%',
                'description' => 'Students showing improvement',
                'icon' => 'trending-up',
                'color' => 'orange',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Locations',
                'value' => '3',
                'description' => 'Across Gilgit-Baltistan',
                'icon' => 'map-pin',
                'color' => 'green',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($metrics as $metric) {
            ImpactMetric::updateOrCreate(
                ['title' => $metric['title']],
                $metric
            );
        }
    }
}
