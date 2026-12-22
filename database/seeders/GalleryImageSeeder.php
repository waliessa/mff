<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GalleryImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campus = GalleryCategory::where('slug', 'campus-classrooms')->first();
        $rehab = GalleryCategory::where('slug', 'rehabilitation-therapies')->first();
        $education = GalleryCategory::where('slug', 'inclusive-education')->first();
        $events = GalleryCategory::where('slug', 'events-co-curricular')->first();

        $images = [
            [
                'gallery_category_id' => $rehab?->id,
                'title' => 'Sensory Integration & Fine Motor Play Session',
                'caption' => 'A young student working with a senior therapist using tactile wooden puzzles to strengthen fine motor dexterity and cognitive focus.',
                'image' => 'images/donations/donation-impact-girl.jpg',
                'alt_text' => 'Student and therapist engaged in interactive developmental play session',
                'date_taken' => '2026-03-15',
                'location' => 'Rehabilitation Centre, Jutial Campus',
                'is_featured' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'gallery_category_id' => $education?->id,
                'title' => 'Inclusive Early Years Classroom Activity',
                'caption' => 'Students collaborating with hands-on Montessori learning tools under the guidance of certified educators.',
                'image' => 'images/about/about-intro-classroom.png',
                'alt_text' => 'Inclusive classroom learning environment at Mehnaz Fatima Foundation',
                'date_taken' => '2026-02-10',
                'location' => 'Montessori Wing, Jutial Campus',
                'is_featured' => true,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'gallery_category_id' => $campus?->id,
                'title' => 'Main Campus & Outdoor Play Learning Grounds',
                'caption' => 'The accessible outdoor courtyard where children of diverse abilities play, socialize, and participate in morning assemblies.',
                'image' => 'images/about/about-hero-bg.png',
                'alt_text' => 'Mehnaz Fatima Foundation campus courtyard and main complex',
                'date_taken' => '2026-01-20',
                'location' => 'Main Campus Grounds, Gilgit',
                'is_featured' => false,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'gallery_category_id' => $events?->id,
                'title' => 'Community Welfare & Student Support Initiative',
                'caption' => 'Faculty, community members, and volunteers coming together for inclusive outreach and student welfare programs.',
                'image' => 'images/hero-community.jpg',
                'alt_text' => 'Community outreach gathering and student empowerment event',
                'date_taken' => '2025-11-18',
                'location' => 'MFF Auditorium, Jutial',
                'is_featured' => false,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'gallery_category_id' => $education?->id,
                'title' => 'Foundational Education & Conceptual Learning',
                'caption' => 'Empowering children from underserved backgrounds through child-centred learning pedagogy and assistive learning materials.',
                'image' => 'images/cause-education.jpg',
                'alt_text' => 'Children studying with learning materials in classroom',
                'date_taken' => '2025-10-05',
                'location' => 'Junior Wing, Gilgit Campus',
                'is_featured' => false,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'gallery_category_id' => $events?->id,
                'title' => 'Historical Milestone & Silver Jubilee Commemoration',
                'caption' => 'Celebrating over two decades of dedicated service to children with special needs and the Gilgit-Baltistan community.',
                'image' => 'images/about/about-story-history.png',
                'alt_text' => 'Commemorative photo of founders, board members, and educators',
                'date_taken' => '2025-08-25',
                'location' => 'Foundation Hall, Gilgit',
                'is_featured' => false,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($images as $img) {
            GalleryImage::updateOrCreate(
                ['title' => $img['title']],
                $img
            );
        }
    }
}
