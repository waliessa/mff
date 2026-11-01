<?php

namespace Database\Seeders;

use App\Models\LatestUpdate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LatestUpdateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $updates = [
            [
                'title' => 'Mehnaz Fatima School Awarded for Excellence',
                'slug' => Str::slug('Mehnaz Fatima School Awarded for Excellence'),
                'category' => 'Award & Recognition',
                'excerpt' => 'The Mehnaz Fatima School receives accolades for its innovative approach to education and commitment to student success.',
                'content' => '<p>The Mehnaz Fatima School has been honored with a prestigious regional award for academic excellence, celebrating our pioneering inclusive pedagogy and commitment to uplifting students of all abilities.</p><p>Our dedicated teaching staff and leadership continue to set regional benchmarks in nurturing inclusive learning environments and child development.</p>',
                'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-11-05',
                'location' => 'Gilgit, Gilgit-Baltistan',
                'button_label' => 'Read more',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Product Achievement Alert',
                'slug' => Str::slug('Product Achievement Alert'),
                'category' => 'Achievement',
                'excerpt' => 'We are delighted to share that Ayima Ikram (daughter of Ikram Dad), a student of Mehnaz Fatima Foundation, has secured a provisional group-wise position in SSC Computer Science.',
                'content' => '<p>We are delighted to share that <strong>Ayima Ikram</strong>, an exceptional student of Mehnaz Fatima Foundation, has secured a provisional 1st group-wise position in the Secondary School Certificate board examinations.</p>',
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-10-15',
                'location' => 'Gilgit, Pakistan',
                'button_label' => 'Read more',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'At Mehnaz Fatima Foundation, a Special Guidance Session',
                'slug' => Str::slug('At Mehnaz Fatima Foundation a Special Guidance Session'),
                'category' => 'Student Care',
                'excerpt' => 'At Mehnaz Fatima Foundation, a special guidance session was organized for senior students, focusing on self-care, emotional well-being, and behavioral transitions.',
                'content' => '<p>At Mehnaz Fatima Foundation, an interactive special guidance session was organized for senior students focusing on adolescent wellness, emotional resilience, and positive peer communication.</p>',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-10-18',
                'location' => 'Senior Campus, Jutial, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Ms. Jennifer Shield, Inclusive Education Training Workshop',
                'slug' => Str::slug('Ms Jennifer Shield Inclusive Education Training Workshop'),
                'category' => 'Capacity Building',
                'excerpt' => 'Ms. Jennifer Shield, an Inclusive Education expert from Canada, conducted an intensive 3-day training workshop for academic and clinical therapy staff.',
                'content' => '<p>Ms. Jennifer Shield, an acclaimed Inclusive Education specialist from Canada, conducted a comprehensive training session on individualized learning plans and classroom behavioral adaptations.</p>',
                'image' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-10-22',
                'location' => 'MFF Training Hall, Jutial, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Annual Inclusive Sports Gala & Athletics Day',
                'slug' => Str::slug('Annual Inclusive Sports Gala Athletics Day'),
                'category' => 'Sports & Health',
                'excerpt' => 'Students across all grade levels and specialized abilities participated in track events, relay races, and sensory motor games with immense spirit.',
                'content' => '<p>The annual sports festival brought together students, parents, and community partners in celebration of physical activity, teamwork, and inclusive athletics.</p>',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-11-12',
                'location' => 'MFF Sports Ground, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Community Clean Water & Inclusive Health Drive',
                'slug' => Str::slug('Community Clean Water Inclusive Health Drive'),
                'category' => 'Community Welfare',
                'excerpt' => 'MFF partnered with local healthcare volunteers to provide clean water distribution and specialized pediatric health screenings in rural Gilgit communities.',
                'content' => '<p>Over 300 families received access to clean drinking water resources, medical screenings, and nutritional guidance through our community outreach initiatives.</p>',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-11-20',
                'location' => 'Community Outreach Center, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'STEM & Robotics Exhibition by Junior Innovators',
                'slug' => Str::slug('STEM & Robotics Exhibition by Junior Innovators'),
                'category' => 'Innovation & Tech',
                'excerpt' => 'Our inclusive robotics lab presented automated greenhouse prototypes and assistive communication boards built by students.',
                'content' => '<p>Students from both mainstream and specialized learning streams collaborated on interactive engineering projects, showcasing automated climate sensors, coding simulations, and accessible technology kits designed for neurodivergent peers.</p>',
                'image' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-12-01',
                'location' => 'MFF Innovation Lab, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'title' => 'Sensory Integration Therapy Wing Expansion Inaugurated',
                'slug' => Str::slug('Sensory Integration Therapy Wing Expansion Inaugurated'),
                'category' => 'Therapy & Rehabilitation',
                'excerpt' => 'A newly expanded clinical wing equipped with vestibular swings, tactile pathways, and occupational therapy equipment is now operational.',
                'content' => '<p>The upgraded sensory integration facility enables our multidisciplinary therapy team to double therapy capacity for children diagnosed with autism, cerebral palsy, and developmental delays across the Gilgit valley.</p>',
                'image' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-12-10',
                'location' => 'Rehabilitation Center, Jutial, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'title' => 'Parent Empowerment & Early Intervention Seminar',
                'slug' => Str::slug('Parent Empowerment & Early Intervention Seminar'),
                'category' => 'Capacity Building',
                'excerpt' => 'Over 80 parents and caregivers joined pediatric developmental specialists to learn practical home intervention strategies.',
                'content' => '<p>The workshop focused on communication scaffolds, emotional regulation routines, and rights-based inclusive advocacy for families with special needs children in northern mountain districts.</p>',
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2024-12-18',
                'location' => 'MFF Conference Hall, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'title' => 'Winter Visual Arts & Calligraphy Showcase',
                'slug' => Str::slug('Winter Visual Arts & Calligraphy Showcase'),
                'category' => 'Award & Recognition',
                'excerpt' => 'An inspiring art exhibition celebrating the colorful talents and creative expressions of MFF young artists.',
                'content' => '<p>The exhibition featured water colors, mountain landscapes, and traditional calligraphy created by students with diverse abilities, with selected artwork auctioned to support student scholarship funds.</p>',
                'image' => 'https://images.unsplash.com/photo-1460518451285-97b6aa326961?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2025-01-08',
                'location' => 'MFF School Auditorium, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'title' => 'Cross-Valley Inclusive Teacher Training Cohort Graduated',
                'slug' => Str::slug('Cross-Valley Inclusive Teacher Training Cohort Graduated'),
                'category' => 'Capacity Building',
                'excerpt' => 'Forty-five educators from remote valleys of Hunza, Nagar, and Ghizer completed our certified inclusive pedagogy program.',
                'content' => '<p>The graduating cohort completed 120 contact hours in universal design for learning (UDL), screening tools, and differentiated assessment strategies to establish inclusive classrooms in their home institutions.</p>',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2025-01-20',
                'location' => 'MFF Teacher Development Center, Gilgit',
                'button_label' => 'Read more',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'title' => 'Community Inclusive Literacy Drive in Shigar & Skardu',
                'slug' => Str::slug('Community Inclusive Literacy Drive in Shigar & Skardu'),
                'category' => 'Community Welfare',
                'excerpt' => 'Mobile learning kits and braille/tactile storybooks were distributed to 25 remote village schools.',
                'content' => '<p>Through partnerships with community youth networks, MFF delivered specialized learning libraries, sensory math tools, and accessible reading kits to support inclusive education in Baltistan valleys.</p>',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=800&q=80',
                'event_date' => '2025-02-02',
                'location' => 'Baltistan Regional Coordination Office',
                'button_label' => 'Read more',
                'sort_order' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($updates as $update) {
            LatestUpdate::updateOrCreate(
                ['slug' => $update['slug']],
                $update
            );
        }
    }
}
