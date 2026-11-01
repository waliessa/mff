<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\ProgramDetail;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Program Categories
        $generalEducation = ProgramCategory::firstOrCreate(
            ['slug' => 'general-education'],
            [
                'name' => 'General Education',
                'description' => 'Academic curricula adhering to AKU-EB and national educational standards.',
                'banner_image' => '/images/hero-community.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $earlyChildhoodCategory = ProgramCategory::firstOrCreate(
            ['slug' => 'early-childhood-development'],
            [
                'name' => 'Early Childhood Development',
                'description' => 'Montessori-centered foundation stage preparing young learners for lifelong exploration.',
                'banner_image' => '/images/cause-education.jpg',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $inclusiveCategory = ProgramCategory::firstOrCreate(
            ['slug' => 'inclusive-special-education'],
            [
                'name' => 'Inclusive & Special Education',
                'description' => 'Therapy, assistive learning, and individualized rehabilitation programs.',
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        $hrdCategory = ProgramCategory::firstOrCreate(
            ['slug' => 'human-resource-development'],
            [
                'name' => 'Human Resource Development',
                'description' => 'Capacity building and professional certifications for teachers and educators.',
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        // 2. Program 1: Montessori & Early Childhood Education (Exact from Image 1)
        $montessori = Program::updateOrCreate(
            ['slug' => 'montessori-early-childhood'],
            [
                'program_category_id' => $earlyChildhoodCategory->id,
                'title' => 'Montessori & Early Childhood Education',
                'summary' => 'Building strong foundations through the Montessori Method nurturing curiosity, independence, and lifelong learning from the earliest years.',
                'show_breadcrumb_banner' => true,
                'breadcrumb_banner_image' => '/images/cause-education.jpg',
                'breadcrumb_banner_title' => 'Montessori & Early Childhood Education',
                'breadcrumb_banner_subtitle' => 'Building strong foundations through child-centered discovery, sensory play, and holistic developmental milestones.',
                'breadcrumb_banner_overlay' => 'brand',
                'image' => '/images/cause-education.jpg',
                'icon' => 'montessori',
                'badge' => 'Ages 3-8',
                'color' => 'orange',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        ProgramDetail::updateOrCreate(
            [
                'program_id' => $montessori->id,
                'title' => 'What is early childhood education',
            ],
            [
                'subtitle' => 'Foundational Development Principles',
                'content' => 'Early Childhood Education (ECE) focuses on the development of children from birth to age eight. According to WHO, it encompasses physical, socio-emotional, cognitive, and motor growth during these formative years.',
                'layout_style' => 'image_right',
                'image' => '/images/cause-education.jpg',
                'images' => [
                    '/images/cause-education.jpg',
                ],
                'badges' => [
                    ['label' => 'Cognitive', 'icon' => 'brain', 'color' => '#5F7425'],
                    ['label' => 'Emotional', 'icon' => 'smile', 'color' => '#CB76ED'],
                    ['label' => 'Social', 'icon' => 'users', 'color' => '#DC5454'],
                    ['label' => 'Motor', 'icon' => 'runner', 'color' => '#0B858B'],
                ],
                'display_order' => 1,
                'is_active' => true,
            ]
        );

        // 3. Program 2: Health & Physical Education (Exact from Image 2)
        $healthProgram = Program::updateOrCreate(
            ['slug' => 'health-physical-education'],
            [
                'program_category_id' => $generalEducation->id,
                'title' => 'Health & Physical Education',
                'summary' => 'At Mehnaz Fatima School we believe that a healthy body fosters a healthy mind.',
                'show_breadcrumb_banner' => true,
                'breadcrumb_banner_image' => '/images/cause-health.jpg',
                'breadcrumb_banner_title' => 'Health & Physical Education',
                'breadcrumb_banner_subtitle' => 'Nurturing sound minds and resilient bodies through active movement, competitive sports, and mindful wellness.',
                'breadcrumb_banner_overlay' => 'dark',
                'image' => '/images/cause-health.jpg',
                'icon' => 'sports',
                'badge' => 'Wellness & Sports',
                'color' => 'green',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        // Detail 1: Physical Education Program (2x2 Multi Image Grid)
        ProgramDetail::updateOrCreate(
            [
                'program_id' => $healthProgram->id,
                'title' => 'Physical Education Program',
            ],
            [
                'subtitle' => 'We offer different activities and sports:',
                'content' => '<p>Our structured physical education curriculum builds lifelong healthy habits, motor development, and collaborative teamwork through daily interactive routines:</p><ul><li><strong>Regular physical fitness sessions</strong> promoting strength and aerobic health</li><li><strong>Competitive sports</strong> including football, cricket, badminton, athletics, and gymnastics</li><li><strong>Morning exercises &amp; yoga</strong> fostering mental focus and emotional balance</li><li><strong>Annual Sports Day</strong> and inter-house developmental competitions</li></ul>',
                'layout_style' => 'multi_image_grid',
                'image' => '/images/hero-1.jpg',
                'images' => [
                    '/images/hero-1.jpg',
                    '/images/hero-2.jpg',
                    '/images/hero-3.jpg',
                    '/images/cause-health.jpg',
                ],
                'badges' => [
                    ['label' => 'Athletics', 'icon' => 'runner', 'color' => '#0B858B'],
                    ['label' => 'Team Sports', 'icon' => 'users', 'color' => '#EF7F2E'],
                    ['label' => 'Gymnastics', 'icon' => 'sparkles', 'color' => '#CB76ED'],
                ],
                'display_order' => 1,
                'is_active' => true,
            ]
        );

        // Detail 2: Health Education (Image on Left)
        ProgramDetail::updateOrCreate(
            [
                'program_id' => $healthProgram->id,
                'title' => 'Health Education',
            ],
            [
                'subtitle' => 'Emphasize health awareness and mental well-being education including:',
                'content' => '<p>Health awareness workshops empower students and families with crucial hygiene and developmental knowledge:</p><ul><li><strong>Routine health assessments</strong> including pediatric dental and vision screenings</li><li><strong>Nutritional guidance</strong>, wholesome meal plans, and clean drinking water protocols</li><li><strong>Preventive hygiene habits</strong> and sanitization awareness campaigns</li><li><strong>Mental health awareness</strong> and positive emotional resilience coaching</li></ul>',
                'layout_style' => 'image_left',
                'image' => '/images/cause-education.jpg',
                'images' => [
                    '/images/cause-education.jpg',
                ],
                'badges' => [
                    ['label' => 'Hygiene', 'icon' => 'smile', 'color' => '#0B858B'],
                    ['label' => 'Nutrition', 'icon' => 'heart', 'color' => '#EF7F2E'],
                    ['label' => 'Wellness', 'icon' => 'brain', 'color' => '#5F7425'],
                ],
                'display_order' => 2,
                'is_active' => true,
            ]
        );

        // 4. Program 3: Middle School (AKU-EB PBL)
        $middleSchool = Program::updateOrCreate(
            ['slug' => 'middle-school-aku-eb-pbl'],
            [
                'program_category_id' => $generalEducation->id,
                'title' => 'Middle School (AKU-EB PBL)',
                'summary' => 'Project-based learning program that develops critical thinking and problem-solving skills.',
                'image' => '/images/hero-1.jpg',
                'icon' => 'pbl',
                'badge' => 'AKU-EB Board',
                'color' => 'green',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        ProgramDetail::updateOrCreate(
            [
                'program_id' => $middleSchool->id,
                'title' => 'Project-Based Learning (PBL) Framework',
            ],
            [
                'subtitle' => 'Inquiry-Driven Secondary Education',
                'content' => 'Students investigate real-world scientific and social challenges. Through research and hands-on projects, they develop collaborative leadership, critical reasoning, and academic rigor in preparation for board exams.',
                'layout_style' => 'image_right',
                'image' => '/images/hero-1.jpg',
                'images' => ['/images/hero-1.jpg'],
                'badges' => [
                    ['label' => 'Critical Thinking', 'icon' => 'brain', 'color' => '#5F7425'],
                    ['label' => 'STEM Projects', 'icon' => 'sparkles', 'color' => '#0B858B'],
                    ['label' => 'Leadership', 'icon' => 'users', 'color' => '#EF7F2E'],
                ],
                'display_order' => 1,
                'is_active' => true,
            ]
        );

        // 5. Program 4: Rehabilitation & Inclusive Education
        $rehab = Program::updateOrCreate(
            ['slug' => 'rehabilitation-inclusive-education'],
            [
                'program_category_id' => $inclusiveCategory->id,
                'title' => 'Rehabilitation & Inclusive Education',
                'summary' => 'Specialized support for children with special needs, ensuring no child is left behind.',
                'image' => '/images/hero-2.jpg',
                'icon' => 'inclusive',
                'badge' => 'Special Needs',
                'color' => 'orange',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        ProgramDetail::updateOrCreate(
            [
                'program_id' => $rehab->id,
                'title' => 'Clinical Therapy & Assisted Learning',
            ],
            [
                'subtitle' => 'Inclusive Classroom Integration',
                'content' => 'Delivering speech therapy, physiotherapy, occupational therapy, and individual education plans (IEPs) within mainstream classes so all students learn and thrive together.',
                'layout_style' => 'multi_image_grid',
                'image' => '/images/hero-2.jpg',
                'images' => [
                    '/images/hero-2.jpg',
                    '/images/hero-3.jpg',
                    '/images/cause-health.jpg',
                    '/images/cause-education.jpg',
                ],
                'badges' => [
                    ['label' => 'Speech Therapy', 'icon' => 'smile', 'color' => '#CB76ED'],
                    ['label' => 'Physiotherapy', 'icon' => 'runner', 'color' => '#0B858B'],
                    ['label' => 'Inclusion', 'icon' => 'heart', 'color' => '#EF7F2E'],
                ],
                'display_order' => 1,
                'is_active' => true,
            ]
        );

        // 6. Program 5: Human Resource Development
        $hrd = Program::updateOrCreate(
            ['slug' => 'human-resource-development'],
            [
                'program_category_id' => $hrdCategory->id,
                'title' => 'Human Resource Development',
                'summary' => 'Training and capacity building programs for teachers and education professionals.',
                'image' => '/images/hero-3.jpg',
                'icon' => 'hrd',
                'badge' => 'Teacher Training',
                'color' => 'orange',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ]
        );

        ProgramDetail::updateOrCreate(
            [
                'program_id' => $hrd->id,
                'title' => 'Educator Capacity Building Academy',
            ],
            [
                'subtitle' => 'Regional Teacher Training Institute',
                'content' => 'Equipping educators and therapists across Gilgit-Baltistan with progressive inclusive teaching methods, sensory classroom adaptations, and certified child psychology training.',
                'layout_style' => 'image_left',
                'image' => '/images/hero-3.jpg',
                'images' => ['/images/hero-3.jpg'],
                'badges' => [
                    ['label' => 'Certifications', 'icon' => 'book', 'color' => '#5F7425'],
                    ['label' => 'Pedagogy', 'icon' => 'brain', 'color' => '#EF7F2E'],
                    ['label' => 'Community', 'icon' => 'users', 'color' => '#0B858B'],
                ],
                'display_order' => 1,
                'is_active' => true,
            ]
        );
    }
}
