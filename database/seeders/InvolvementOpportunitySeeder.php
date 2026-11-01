<?php

namespace Database\Seeders;

use App\Models\InvolvementOpportunity;
use Illuminate\Database\Seeder;

class InvolvementOpportunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cards = [
            [
                'title' => 'Donate',
                'description' => 'Support our mission with one-time or recurring donations. Every contribution makes a difference.',
                'icon' => 'heart',
                'theme_style' => 'orange_solid',
                'bullet_points' => [
                    'One-time Donation',
                    'Monthly Giving',
                    'Sponsor a Child',
                ],
                'button_label' => 'Learn more',
                'button_url' => '#donate',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Volunteer',
                'description' => "Share your skills and time to directly impact children's lives in our programs.",
                'icon' => 'users',
                'theme_style' => 'orange_soft',
                'bullet_points' => [
                    'Teaching Support',
                    'Administrative Help',
                    'Event Organization',
                ],
                'button_label' => 'Learn more',
                'button_url' => '#contact',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Career Opportunities',
                'description' => 'Join our team of dedicated professionals working to transform education.',
                'icon' => 'briefcase',
                'theme_style' => 'green_soft',
                'bullet_points' => [
                    'Teaching Positions',
                    'Administrative Roles',
                    'Internship Programs',
                ],
                'button_label' => 'Learn more',
                'button_url' => '#contact',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Corporate Partnership',
                'description' => 'Partner with us to create sustainable impact through corporate social responsibility.',
                'icon' => 'handshake',
                'theme_style' => 'amber_soft',
                'bullet_points' => [
                    'One-time Donation',
                    'Monthly Giving',
                    'Sponsor a Child',
                ],
                'button_label' => 'Learn more',
                'button_url' => '#contact',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($cards as $card) {
            InvolvementOpportunity::updateOrCreate(
                ['title' => $card['title']],
                $card
            );
        }
    }
}
