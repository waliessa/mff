<?php

namespace Database\Seeders;

use App\Models\SchoolFacility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SchoolFacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'title' => 'Sensory Integration & Physical Therapy Gymnasium',
                'category' => 'Special Needs & Therapy',
                'image' => 'images/about/about-intro-classroom.png',
                'description' => '<h3>Dedicated Neurodiverse Rehabilitation</h3>
<p>Our purpose-built <strong>Sensory Integration Gymnasium</strong> is outfitted with world-class therapeutic equipment tailored for children with cerebral palsy, autism spectrum disorder (ASD), Down syndrome, and sensory processing disorders.</p>
<ul>
    <li>Suspended vestibular swings, climbing walls, and sensory tactile pathways.</li>
    <li>Dedicated occupational therapists and licensed physiotherapists on duty.</li>
    <li>Customizable lighting, acoustic damping, and padded ball pits for sensory regulation.</li>
</ul>
<p>Each child receives a personalized therapy trajectory integrated into their daily academic timetable.</p>',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Montessori Early Childhood Activity Wings',
                'category' => 'Academic & Early Learning',
                'image' => 'images/about/about-story-history.png',
                'description' => '<h3>Child-Centred Foundation Learning</h3>
<p>Designed strictly following authentic <strong>Maria Montessori pedagogy</strong>, our early years classrooms feature open-plan learning stations with child-height furniture and self-correcting sensorial materials.</p>
<ul>
    <li>Practical Life exercises promoting fine-motor coordination and self-reliance.</li>
    <li>Sensorial materials including Pink Towers, Broad Stairs, and Cylinder Blocks.</li>
    <li>Bilingual phonics corners and numeracy counters encouraging experiential exploration.</li>
</ul>
<p>Certified Montessori directresses guide each learner at their unique developmental pace.</p>',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Inclusive Computer & Digital Literacy Lab',
                'category' => 'Science & Technology',
                'image' => 'images/hero-community.jpg',
                'description' => '<h3>Empowering Minds with Modern Computing</h3>
<p>Our modern IT suite is equipped with high-speed workstations, ergonomic peripherals, and <strong>assistive accessibility technology</strong> ensuring that every child—regardless of physical or learning differences—masters digital literacy.</p>
<ul>
    <li>Screen-reading software, high-contrast keyboards, and adaptive joysticks.</li>
    <li>Coding curricula introducing algorithmic logic, scratch programming, and digital arts.</li>
    <li>Safe, content-filtered high-speed internet connectivity.</li>
</ul>
<p>Equipping students with 21st-century technological skills for higher education and vocational independence.</p>',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Inclusive Sports Arena & Outdoor Play Complex',
                'category' => 'Sports & Physical Health',
                'image' => 'images/cause-education.jpg',
                'description' => '<h3>Universal Athletics, Teamwork & Recreation</h3>
<p>Outdoor physical exercise and sportsmanship are central to holistic child development. Our expansive <strong>sports arena</strong> is 100% barrier-free and engineered for integrated athletic events.</p>
<ul>
    <li>All-weather multi-sport turf for football, cricket, and collaborative athletics.</li>
    <li>Wheelchair-accessible ramps, safety rubberized jogging circuits, and adaptive swings.</li>
    <li>Annual provincial sports championships connecting special athletes with mainstream peers.</li>
</ul>
<p>Physical fitness coaching conducted under the supervision of specialized adaptive physical education instructors.</p>',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Speech, Hearing & Language Therapy Suites',
                'category' => 'Special Needs & Therapy',
                'image' => 'images/cause-health.jpg',
                'description' => '<h3>Clinical Speech Development & Audiology</h3>
<p>Our clinical speech unit provides specialized diagnostic testing and therapeutic interventions for children experiencing speech delays, articulation issues, stuttering, and hearing impairments.</p>
<ul>
    <li>Soundproof acoustic suites equipped with computerized speech training stations.</li>
    <li>Oral-motor therapeutic devices, mirror auditory feedback, and sign language training.</li>
    <li>Collaborative parent counseling sessions for home communication support.</li>
</ul>
<p>Helping children find their voice, express thoughts, and communicate confidently with families and peers.</p>',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Library & Audio-Visual Resource Centre',
                'category' => 'Academic & Early Learning',
                'image' => 'images/slider-1-bg.jpg',
                'description' => '<h3>A Vibrant Hub for Reading & Multimedia Inquiry</h3>
<p>Housing over 8,000 carefully curated titles in English and Urdu, our resource centre fosters an enduring love for literature, scientific inquiry, and storytelling.</p>
<ul>
    <li>Large-print publications, illustrated picture encyclopedias, and Braille editions.</li>
    <li>Interactive audio-visual screening zone with smart digital interactive panels.</li>
    <li>Quiet reading nooks and collaborative group study pods.</li>
</ul>
<p>A welcoming sanctuary inspiring curiosity, empathy, and intellectual exploration across all age groups.</p>',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            $slug = Str::slug($facility['title']);
            SchoolFacility::updateOrCreate(
                ['slug' => $slug],
                array_merge($facility, ['slug' => $slug])
            );
        }
    }
}
