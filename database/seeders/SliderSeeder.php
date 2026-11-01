<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'badge' => 'Empowering Every Child',
                'badge_icon' => 'heroicon-o-heart',
                'title' => 'Inclusive Education for Every Child in Gilgit-Baltistan',
                'description' => 'The Mehnaz Fatima Foundation is dedicated to providing quality, inclusive education for young children and children with special needs. We believe every child deserves the opportunity to learn, grow, and thrive in their community.',
                'image' => 'images/slider-1-bg.jpg',
                'primary_button_label' => 'Donate Now',
                'primary_button_url' => '#donate',
                'secondary_button_label' => 'Learn more about our program',
                'secondary_button_url' => '#programs',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'badge' => 'Special Needs & Rehabilitation',
                'badge_icon' => 'heroicon-o-bolt',
                'title' => 'Specialized Therapy & Dedicated Rehabilitation',
                'description' => 'Providing physical, speech, occupational, and sensory therapies to children with developmental challenges. We ensure every child receives personalized support to build confidence and independence.',
                'image' => 'images/cause-health.jpg',
                'primary_button_label' => 'Support Therapy Care',
                'primary_button_url' => '#donate',
                'secondary_button_label' => 'Learn more about our program',
                'secondary_button_url' => '#programs',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'badge' => 'Community Outreach & Impact',
                'badge_icon' => 'heroicon-o-user-group',
                'title' => 'Building Resilient Communities & Safe Futures',
                'description' => 'Partnering with rural families across Gilgit-Baltistan to implement clean drinking water filtration systems, early childhood development initiatives, and community rehabilitation.',
                'image' => 'images/hero-community.jpg',
                'primary_button_label' => 'Support Our Mission',
                'primary_button_url' => '#donate',
                'secondary_button_label' => 'Learn more about our program',
                'secondary_button_url' => '#programs',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            Slider::updateOrCreate(
                ['title' => $slide['title']],
                $slide
            );
        }
    }
}
