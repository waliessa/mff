<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Mrs. Sara Khan',
                'role' => 'Parent of Grade 5 Student',
                'content' => 'Mehnaz Fatima School has transformed my child’s learning experience. The teachers truly understand each student’s strengths and challenges, and they go the extra mile to support them. I’ve seen my daughter grow more confident, responsible, and motivated every day.',
                'avatar' => null,
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Mr. Ahmed Ali',
                'role' => 'Parent of Grade 7 Student',
                'content' => 'The inclusive environment at Mehnaz Fatima School has not only helped my son academically but has also made him feel valued and accepted. The extracurricular activities available have sparked his passion for learning outside of the classroom.',
                'avatar' => null,
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Mrs. Aisha Rahman',
                'role' => 'Parent of Grade 3 Student',
                'content' => 'As a parent, I am impressed with the school’s dedication to fostering creativity and critical thinking. My child loves going to school and is thriving in such a nurturing atmosphere. I couldn’t ask for a better learning environment.',
                'avatar' => null,
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Ali Raza',
                'role' => 'Alumnus & Software Engineer',
                'content' => 'The inclusive and compassionate foundation I received at Mehnaz Fatima gave me the confidence to pursue higher education and build a career in technology. I am forever grateful for the dedicated educators who believed in me.',
                'avatar' => null,
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Dr. Farhana Begum',
                'role' => 'Community Partner & Pediatric Specialist',
                'content' => 'The therapy and rehabilitation facilities at MFF are regional benchmarks. The individualized attention given to children with neurodevelopmental needs creates measurable, life-changing progress.',
                'avatar' => null,
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Mr. Tariq Mehmood',
                'role' => 'Parent of Inclusive Learning Student',
                'content' => 'Seeing my child flourish alongside peers of diverse abilities has been an extraordinary blessing. The empathy and professionalism of the MFF therapists and faculty are truly unmatched in Gilgit-Baltistan.',
                'avatar' => null,
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($testimonials as $data) {
            Testimonial::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
