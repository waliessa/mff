<?php

namespace Database\Seeders;

use App\Models\ImpactStory;
use Illuminate\Database\Seeder;

class ImpactStorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stories = [
            [
                'title' => 'Transforming Lives Through Education',
                'quote' => "Thanks to the Mehnaz Fatima Foundation, my daughter Ayesha, who has special needs, now reads, writes, and participates confidently in class activities. The foundation's inclusive approach has given her the tools to succeed and dream bigger.",
                'author_name' => 'Amina Fatima',
                'author_role' => 'Parent, Gilgit',
                'author_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=160&h=160&q=80',
                'stats' => [
                    ['value' => '100%', 'label' => 'Attendance Rate', 'color' => 'green'],
                    ['value' => '85%', 'label' => 'Skill improvement', 'color' => 'teal'],
                    ['value' => '85%', 'label' => 'Parent Satisfaction', 'color' => 'orange'],
                    ['value' => '75%', 'label' => 'Continue education', 'color' => 'amber'],
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Breaking Barriers from the Start',
                'quote' => 'Seeing my son with developmental delays learn alongside his peers with warmth and specialized therapy changed our entire outlook. The early intervention center gave us hope and gave Ali a joyful childhood.',
                'author_name' => 'Muhammad Raza',
                'author_role' => 'Parent, Skardu',
                'author_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=160&h=160&q=80',
                'stats' => [
                    ['value' => '95%', 'label' => 'Speech Progress', 'color' => 'green'],
                    ['value' => '90%', 'label' => 'Social Inclusion', 'color' => 'teal'],
                    ['value' => '100%', 'label' => 'Regular Therapy', 'color' => 'orange'],
                    ['value' => '80%', 'label' => 'Early Literacy', 'color' => 'amber'],
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Empowering Independence and Dignity',
                'quote' => 'The specialized vocational training and physical therapy provided by Mehnaz Fatima Foundation helped our students develop practical life skills, self-reliance, and confidence for a dignified future.',
                'author_name' => 'Samina Baig',
                'author_role' => 'Educator & Therapist, Hunza',
                'author_avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=160&h=160&q=80',
                'stats' => [
                    ['value' => '92%', 'label' => 'Graduation Rate', 'color' => 'green'],
                    ['value' => '88%', 'label' => 'Confident Learning', 'color' => 'teal'],
                    ['value' => '500+', 'label' => 'Hours of Care', 'color' => 'orange'],
                    ['value' => '100%', 'label' => 'Inclusive Support', 'color' => 'amber'],
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($stories as $story) {
            ImpactStory::updateOrCreate(
                ['title' => $story['title']],
                $story
            );
        }
    }
}
