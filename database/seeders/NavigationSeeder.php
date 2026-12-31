<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Top Utility Bar Menu
        $topbarMenu = Menu::updateOrCreate(
            ['location' => 'topbar'],
            [
                'name' => 'Top Utility Bar',
                'description' => 'Admissions & ECD Enrollment Open for Academic Session 2026–2027',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $topbarItems = [
            ['title' => 'Alumni', 'url' => '#alumni', 'sort_order' => 1],
            ['title' => 'Alumni Registration', 'url' => '#alumni-reg', 'sort_order' => 2],
            ['title' => 'Our Team', 'url' => '#team', 'sort_order' => 3],
            ['title' => 'Downloads', 'url' => '#downloads', 'sort_order' => 4],
        ];

        foreach ($topbarItems as $item) {
            MenuItem::updateOrCreate(
                ['menu_id' => $topbarMenu->id, 'title' => $item['title']],
                array_merge($item, ['is_active' => true, 'target' => '_self'])
            );
        }

        // 2. Main Navigation Menu
        $mainMenu = Menu::updateOrCreate(
            ['location' => 'main'],
            [
                'name' => 'Main Navigation',
                'description' => 'Primary site navigation header and mobile drawer menu',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        // About Us Dropdown
        $aboutUs = MenuItem::updateOrCreate(
            ['menu_id' => $mainMenu->id, 'title' => 'About Us'],
            ['url' => '#about', 'sort_order' => 1, 'is_active' => true]
        );

        $aboutChildren = [
            ['title' => 'Our Story & Mission', 'url' => '#about', 'description' => 'History and foundational values', 'sort_order' => 1],
            ['title' => 'Guiding Principles', 'url' => '#values', 'description' => 'Dignity, inclusion & sustainability', 'sort_order' => 2],
            ['title' => 'Accreditations & Achievements', 'url' => '/accreditations-and-achievements', 'description' => 'SECP, PCP, EAD & regional bodies', 'sort_order' => 3],
            ['title' => 'Board & Leadership', 'url' => '#team', 'description' => 'Our trustees and executive advisory', 'sort_order' => 4],
            ['title' => 'Certifications & Audits', 'url' => '#downloads', 'description' => 'Financial reports & credentials', 'sort_order' => 5],
        ];

        foreach ($aboutChildren as $child) {
            MenuItem::updateOrCreate(
                ['menu_id' => $mainMenu->id, 'parent_id' => $aboutUs->id, 'title' => $child['title']],
                array_merge($child, ['is_active' => true])
            );
        }

        // Programs Dropdown
        $programs = MenuItem::updateOrCreate(
            ['menu_id' => $mainMenu->id, 'title' => 'Programs'],
            ['url' => '#programs', 'sort_order' => 2, 'is_active' => true]
        );

        $programsChildren = [
            ['title' => 'Inclusive School Education', 'url' => '#programs', 'description' => 'From early learning to secondary schooling', 'sort_order' => 1],
            ['title' => 'Special Needs & Therapy', 'url' => '#programs', 'description' => 'Speech, physio & behavioral rehabilitation', 'sort_order' => 2],
            ['title' => 'Early Childhood Development', 'url' => '#programs', 'description' => 'Montessori-inspired foundation programs', 'sort_order' => 3],
            ['title' => 'Community & Water Projects', 'url' => '#programs', 'description' => 'Clean drinking water & nutrition drives', 'sort_order' => 4],
            ['title' => 'Trainings & Professional Development', 'url' => '/trainings', 'description' => 'Campus workshops, internships & capacity building', 'sort_order' => 5],
        ];

        foreach ($programsChildren as $child) {
            MenuItem::updateOrCreate(
                ['menu_id' => $mainMenu->id, 'parent_id' => $programs->id, 'title' => $child['title']],
                array_merge($child, ['is_active' => true])
            );
        }

        // Direct Link: Impact
        MenuItem::updateOrCreate(
            ['menu_id' => $mainMenu->id, 'title' => 'Impact'],
            ['url' => '#impact', 'sort_order' => 3, 'is_active' => true, 'parent_id' => null]
        );

        // Get Involved Dropdown
        $involved = MenuItem::updateOrCreate(
            ['menu_id' => $mainMenu->id, 'title' => 'Get Involved'],
            ['url' => '#involved', 'sort_order' => 4, 'is_active' => true]
        );

        $involvedChildren = [
            ['title' => 'Sponsor a Child', 'url' => '#donate', 'description' => 'Provide monthly educational scholarships', 'sort_order' => 1],
            ['title' => 'Volunteer Opportunities', 'url' => '#contact', 'description' => 'Teach, mentor or support our clinics', 'sort_order' => 2],
            ['title' => 'Corporate Partnerships', 'url' => '#contact', 'description' => 'Collaborative CSR initiatives', 'sort_order' => 3],
        ];

        foreach ($involvedChildren as $child) {
            MenuItem::updateOrCreate(
                ['menu_id' => $mainMenu->id, 'parent_id' => $involved->id, 'title' => $child['title']],
                array_merge($child, ['is_active' => true])
            );
        }

        // Resources Dropdown
        $resources = MenuItem::updateOrCreate(
            ['menu_id' => $mainMenu->id, 'title' => 'Resources'],
            ['url' => '#resources', 'sort_order' => 5, 'is_active' => true]
        );

        $resourcesChildren = [
            ['title' => 'Forms & Prospectus', 'url' => '#downloads', 'description' => 'Download registration & syllabus documents', 'sort_order' => 1],
            ['title' => 'Annual Reports', 'url' => '#downloads', 'description' => 'Transparency and impact metrics', 'sort_order' => 2],
            ['title' => 'Newsletters & Media', 'url' => '#downloads', 'description' => 'Quarterly updates & community stories', 'sort_order' => 3],
        ];

        foreach ($resourcesChildren as $child) {
            MenuItem::updateOrCreate(
                ['menu_id' => $mainMenu->id, 'parent_id' => $resources->id, 'title' => $child['title']],
                array_merge($child, ['is_active' => true])
            );
        }

        // Direct Link: Contact
        MenuItem::updateOrCreate(
            ['menu_id' => $mainMenu->id, 'title' => 'Contact'],
            ['url' => '/contact', 'sort_order' => 6, 'is_active' => true, 'parent_id' => null]
        );

        // CTA Button: Donate Now
        MenuItem::updateOrCreate(
            ['menu_id' => $mainMenu->id, 'title' => 'Donate Now'],
            [
                'url' => '#donate',
                'sort_order' => 7,
                'is_button' => true,
                'button_style' => 'primary',
                'is_active' => true,
                'parent_id' => null,
            ]
        );

        // 3. Footer Column 1: Programs
        $footerPrograms = Menu::updateOrCreate(
            ['location' => 'footer_programs'],
            [
                'name' => 'Programs',
                'description' => 'Footer column for educational and rehabilitation initiatives',
                'is_active' => true,
                'sort_order' => 10,
            ]
        );

        $footerProgramsItems = [
            ['title' => 'Inclusive Schooling', 'url' => '#programs', 'sort_order' => 1],
            ['title' => 'Special Needs Therapy', 'url' => '#programs', 'sort_order' => 2],
            ['title' => 'Early Childhood Development', 'url' => '#programs', 'sort_order' => 3],
            ['title' => 'Clean Water Systems', 'url' => '#programs', 'sort_order' => 4],
            ['title' => 'Community Support', 'url' => '#programs', 'sort_order' => 5],
        ];

        foreach ($footerProgramsItems as $item) {
            MenuItem::updateOrCreate(
                ['menu_id' => $footerPrograms->id, 'title' => $item['title']],
                array_merge($item, ['is_active' => true])
            );
        }

        // 4. Footer Column 2: About MFF
        $footerAbout = Menu::updateOrCreate(
            ['location' => 'footer_about'],
            [
                'name' => 'About MFF',
                'description' => 'Footer column for foundation credentials and leadership',
                'is_active' => true,
                'sort_order' => 11,
            ]
        );

        $footerAboutItems = [
            ['title' => 'Our History', 'url' => '#about', 'sort_order' => 1],
            ['title' => 'Leadership & Board', 'url' => '#values', 'sort_order' => 2],
            ['title' => 'Annual Financials', 'url' => '#impact', 'sort_order' => 3],
            ['title' => 'Certifications & Audits', 'url' => '#downloads', 'sort_order' => 4],
        ];

        foreach ($footerAboutItems as $item) {
            MenuItem::updateOrCreate(
                ['menu_id' => $footerAbout->id, 'title' => $item['title']],
                array_merge($item, ['is_active' => true])
            );
        }

        // 5. Footer Subfooter / Legal
        $footerLegal = Menu::updateOrCreate(
            ['location' => 'footer_legal'],
            [
                'name' => 'Legal & Governance',
                'description' => 'Subfooter links for privacy and organizational governance',
                'is_active' => true,
                'sort_order' => 12,
            ]
        );

        $footerLegalItems = [
            ['title' => 'Privacy Policy', 'url' => '#privacy', 'sort_order' => 1],
            ['title' => 'Terms of Governance', 'url' => '#terms', 'sort_order' => 2],
        ];

        foreach ($footerLegalItems as $item) {
            MenuItem::updateOrCreate(
                ['menu_id' => $footerLegal->id, 'title' => $item['title']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
