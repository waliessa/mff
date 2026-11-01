<?php

namespace Database\Seeders;

use App\Models\SuccessStory;
use Illuminate\Database\Seeder;

class SuccessStorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stories = [
            [
                'name' => 'Shehzada shadab Ali',
                'title' => 'Success Stories',
                'description' => 'Shehzada Shadab Ali, a beacon of academic excellence and leadership, passed SSC-II with an outstanding 94%, marking the beginning of a promising future filled with opportunities and achievements.',
                'image' => null,
                'achievement' => 'Passed SSC-II with 94%',
                'accent_color' => '#F59E0B',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Amina Noor',
                'title' => 'Success Stories',
                'description' => 'Overcoming developmental speech milestones through continuous clinical therapy at MFF, Amina now leads classroom storytelling sessions and actively participates in regional inclusive competitions.',
                'image' => null,
                'achievement' => 'Speech Therapy & Inclusive Excellence',
                'accent_color' => '#EF7F2E',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($stories as $story) {
            SuccessStory::updateOrCreate(
                ['name' => $story['name']],
                $story
            );
        }
    }
}
