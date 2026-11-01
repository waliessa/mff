<?php

namespace Database\Seeders;

use App\Models\AchievementAward;
use Illuminate\Database\Seeder;

class AchievementAwardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $achievements = [
            [
                'title' => 'YES Youth Exchange & Study Program in USA',
                'description' => 'MFF student selected for the prestigious Kennedy-Lugar Youth Exchange and Study (YES) program representing Gilgit-Baltistan and Pakistan in the United States.',
                'image' => null,
                'date' => '2025-08-15',
                'category' => 'Exchange Program',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Annual Distinction & Certificate Presentation',
                'description' => 'Recognizing outstanding academic high-achievers and certified faculty members for conceptual excellence in AKU-EB matriculation exams.',
                'image' => null,
                'date' => '2025-11-20',
                'category' => 'Award Ceremony',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Inclusive Sports & Collaborative Team Festival',
                'description' => 'Celebrating neurodiverse integration and physical education with inclusive sports activities connecting differently-abled learners with mainstream students.',
                'image' => null,
                'date' => null, // Date not required
                'category' => 'Sports',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Montessori Early Childhood Development Milestones',
                'description' => 'Hands-on sensory and conceptual learning methodologies empowering toddlers and young children with self-directed foundational competencies.',
                'image' => null,
                'date' => null, // Date not required
                'category' => 'Academic',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Student Leadership & Morning Assembly Formations',
                'description' => 'Fostering civic responsibility, team discipline, and public speaking through daily student-led morning assemblies and national celebrations.',
                'image' => null,
                'date' => '2026-03-23',
                'category' => 'Community',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($achievements as $data) {
            AchievementAward::updateOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}
