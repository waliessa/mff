<?php

namespace Database\Seeders;

use App\Models\VolunteerRole;
use App\Models\VolunteerSetting;
use Illuminate\Database\Seeder;

class VolunteerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VolunteerSetting::current();

        $roles = [
            [
                'title' => 'Classroom support',
                'badge' => 'Inclusive Classroom',
                'icon' => 'academic-cap',
                'description' => 'Assist teachers in creating an inclusive learning environment by helping children with special needs in classroom activities and learning tasks.',
                'color' => 'orange',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Rehabilitation Assistance',
                'badge' => 'Clinical Therapy',
                'icon' => 'heart',
                'description' => 'Support therapists in rehabilitation sessions by assisting children with exercises and activities that enhance their physical and cognitive development.',
                'color' => 'green',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Community Outreach',
                'badge' => 'Advocacy & Awareness',
                'icon' => 'user-group',
                'description' => 'Participate in awareness programs and community events to promote inclusion and support for children with special needs.',
                'color' => 'orange',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Event & Fundraising Support',
                'badge' => 'Resource Mobilization',
                'icon' => 'gift',
                'description' => 'Assist in organizing events and fundraising activities to help generate awareness and resources for children with special needs.',
                'color' => 'green',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            VolunteerRole::updateOrCreate(
                ['title' => $role['title']],
                $role
            );
        }
    }
}
