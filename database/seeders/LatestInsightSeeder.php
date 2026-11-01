<?php

namespace Database\Seeders;

use App\Models\LatestInsight;
use Illuminate\Database\Seeder;

class LatestInsightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $insights = [
            [
                'title' => 'Awareness Campaign on Digital Citizenship.',
                'duration' => '3:05',
                'video_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                'thumbnail' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=640&q=80',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Sports week day 3, Game on Hai!',
                'duration' => '4:23',
                'video_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                'thumbnail' => 'https://images.unsplash.com/photo-1526676037777-05a232554f77?auto=format&fit=crop&w=640&q=80',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Annual Sports Week - 2024',
                'duration' => '3:38',
                'video_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                'thumbnail' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=640&q=80',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Eid Milad Un Nabi Celebration at MFF',
                'duration' => '6:58',
                'video_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                'thumbnail' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=640&q=80',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Defence Day Celebrations at MFF.',
                'duration' => '5:14',
                'video_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                'thumbnail' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=640&q=80',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($insights as $insight) {
            LatestInsight::updateOrCreate(
                ['title' => $insight['title']],
                $insight
            );
        }
    }
}
