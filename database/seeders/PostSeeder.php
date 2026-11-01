<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriesData = [
            [
                'title' => 'Student Achievements',
                'slug' => 'student-achievements',
                'subtitle' => 'Celebrating the milestones, honors, and successes of our learners.',
                'description' => 'Stories highlighting personal accomplishments, admissions, scholarships, and milestones achieved by Mehnaz Fatima students.',
                'image' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-10-01',
                'sort_order' => 1,
            ],
            [
                'title' => 'Community Service',
                'slug' => 'community-service',
                'subtitle' => 'Student-led stewardship, environmental drives, and social responsibility.',
                'description' => 'Initiatives where students, educators, and volunteers collaborate to uplift local neighborhoods and ecosystems.',
                'image' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-10-15',
                'sort_order' => 2,
            ],
            [
                'title' => 'Sports & Physical Education',
                'slug' => 'sports-physical-education',
                'subtitle' => 'Adaptive athletics, sports tournaments, and healthy lifestyle activities.',
                'description' => 'Inclusive athletic championships fostering teamwork, motor coordination, and sportsmanship across diverse ability groups.',
                'image' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-01',
                'sort_order' => 3,
            ],
            [
                'title' => 'Arts & Creative Expression',
                'slug' => 'arts-creative-expression',
                'subtitle' => 'Visual art exhibitions, pottery, calligraphy, and expressive therapy.',
                'description' => 'Celebrating the boundless imagination and artistic talents nurtured in our inclusive creative studios.',
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-05',
                'sort_order' => 4,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = PostCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $postsData = [
            [
                'category_slug' => 'student-achievements',
                'title' => 'Proud Achievement Alert!',
                'slug' => 'proud-achievement-alert-ayima-ikram',
                'subtitle' => 'Securing prestigious merit admission through dedicated perseverance and guidance.',
                'description' => '<p>We are delighted to share that Ayima Ikram (daughter of Ikram Dad), a student of Mehnaz Fatima Foundation, has secured a provisional admission into a competitive secondary degree program with high academic honors.</p><p>Ayima joined our inclusive education track in early childhood. Her growth exemplifies how child-centered individualized learning plans and caring mentors unlock each student’s fullest potential.</p><p>The entire faculty and board of directors congratulate Ayima and her proud family on this momentous milestone.</p>',
                'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-06',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'student-achievements',
                'title' => 'Proud Achievement Alert: Mathematical Olympiad Finalist',
                'slug' => 'proud-achievement-mathematical-olympiad-finalist',
                'subtitle' => 'Excelling in regional logic, problem solving, and STEM competitions.',
                'description' => '<p>We are delighted to share that our middle school students participated in the regional inter-school STEM and logic competition, achieving top merit rankings.</p><p>Through hands-on laboratory experiments and interactive digital learning aids, our learners continue to demonstrate outstanding competence and analytical enthusiasm.</p>',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-06',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'student-achievements',
                'title' => 'Proud Achievement: Inclusive Debating Championship',
                'slug' => 'proud-achievement-inclusive-debating-championship',
                'subtitle' => 'Amplifying youth voices on equality, climate resilience, and social inclusion.',
                'description' => '<p>Our youth debate delegation delivered inspiring presentations during the Gilgit-Baltistan Inter-Collegiate Dialogue series, receiving top accolades for persuasive argumentation and thoughtful solutions.</p><p>We believe in nurturing confident communicators who champion their communities and speak passionately for inclusive justice.</p>',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-06',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'community-service',
                'title' => 'Community Service Spotlight!',
                'slug' => 'community-service-spotlight',
                'subtitle' => 'Organizing community clean-up and environmental preservation campaigns.',
                'description' => '<p>We proudly announce that the students of Mehnaz Fatima Foundation organized a successful community clean-up event, demonstrating their commitment to environmental stewardship and active citizenship.</p><p>Accompanied by faculty and parent volunteers, students collected over 300 kilograms of recyclable waste along mountain trails and planted native saplings in Jutial, Gilgit.</p>',
                'image' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-10',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'category_slug' => 'sports-physical-education',
                'title' => 'Sports Day Celebration!',
                'slug' => 'sports-day-celebration',
                'subtitle' => 'Showcasing athletic skills, team spirit, and inclusive sportsmanship.',
                'description' => '<p>Join us in congratulating the participants of our annual Sports Day, where students showcased their athletic skills and teamwork in a series of exciting competitions.</p><p>From adaptive track races to relay sprints and collaborative parachute games, every single child was celebrated on the victory podium with medals, certificates, and cheering families.</p>',
                'image' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-15',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'category_slug' => 'student-achievements',
                'title' => 'Proud Achievement: Assistive Literacy Milestones',
                'slug' => 'proud-achievement-assistive-literacy-milestones',
                'subtitle' => 'Mastering digital screen readers and braille keyboards for independent learning.',
                'description' => '<p>We are delighted to share that our visually impaired cohort has achieved full proficiency in assistive typing and digital literacy, enabling them to complete general class assignments independently.</p><p>Investing in adaptive learning technologies transforms barriers into bridges of opportunity.</p>',
                'image' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-06',
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'category_slug' => 'arts-creative-expression',
                'title' => 'Art Exhibition Triumph!',
                'slug' => 'art-exhibition-triumph',
                'subtitle' => 'Displaying expressive paintings, sculptures, and textile crafts.',
                'description' => '<p>We are thrilled to announce that the students of Mehnaz Fatima Foundation displayed their artistic talents at the annual Art Exhibition, receiving accolades from local artists, dignitaries, and community leaders.</p><p>Proceeds from visitor art acquisitions were dedicated to student welfare funds and creative art supply kits for upcoming academic terms.</p>',
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-15',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'category_slug' => 'student-achievements',
                'title' => 'Proud Achievement: Regional Coding & Robotics Challenge',
                'slug' => 'proud-achievement-regional-coding-robotics-challenge',
                'subtitle' => 'Designing smart automated model kits with block-based programming.',
                'description' => '<p>Our junior robotics team earned second position in the regional coding showcase, demonstrating innovative automated sensor prototypes designed to assist peers with mobility needs.</p><p>Congratulations to our tech club instructors and young innovators for leading with creativity!</p>',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-06',
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'category_slug' => 'student-achievements',
                'title' => 'Proud Achievement: Youth Leadership Fellowship',
                'slug' => 'proud-achievement-youth-leadership-fellowship',
                'subtitle' => 'Selected for regional civic empowerment and inclusive mentorship network.',
                'description' => '<p>We are proud to share that senior cohort students have been selected for the prestigious Northern Youth Fellowship, receiving mentorship from national educational leaders and social advocates.</p><p>We remain steadfast in our mission to prepare students to be compassionate changemakers and visionary leaders.</p>',
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
                'date' => '2025-11-06',
                'is_featured' => false,
                'sort_order' => 9,
            ],
        ];

        foreach ($postsData as $post) {
            $catSlug = $post['category_slug'];
            unset($post['category_slug']);
            $post['post_category_id'] = $categories[$catSlug]->id ?? null;

            Post::updateOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }
}
