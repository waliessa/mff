<?php

namespace Database\Seeders;

use App\Models\TeamCategory;
use Illuminate\Database\Seeder;

class TeamCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Patrons',
                'slug' => 'patrons',
                'description' => 'With their vision and support, our Patrons help Mehnaz Fatima Foundation grow as a beacon of hope and inclusive learning in Gilgit-Baltistan.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Board Members',
                'slug' => 'board-members',
                'description' => 'MFF’s Board Members play a vital role in shaping our vision, upholding our values, and leading the foundation with integrity and purpose.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Founding Members',
                'slug' => 'founding-members',
                'description' => 'MFF’s Founding Members envisioned a future of inclusion and education for all, establishing the foundation’s enduring legacy of service and growth.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Executive Leadership & Management',
                'slug' => 'executive-leadership-management',
                'description' => 'Guiding day-to-day operations, pedagogical innovation, clinical programs, and community expansion.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Academic Faculty',
                'slug' => 'academic-faculty',
                'description' => 'Our master educators, speech pathologists, occupational therapists, and special pedagogues.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Clinical Therapists & Support Staff',
                'slug' => 'clinical-therapists-support-staff',
                'description' => 'Dedicated specialists and operational staff empowering every learner daily.',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $data) {
            TeamCategory::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
