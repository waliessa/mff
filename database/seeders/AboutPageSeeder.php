<?php

namespace Database\Seeders;

use App\Models\AboutPillar;
use App\Models\Accreditation;
use App\Models\CallToAction;
use App\Models\HistoryMilestone;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class AboutPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. History Milestones
        $milestones = [
            [
                'year' => '1998',
                'year_badge' => '1998',
                'title' => 'Mehnaz Fatima Educational & Welfare Organization (MFEWO) Established',
                'summary' => 'Founded as MFEWO; launched the first Montessori in Gilgit.',
                'body' => 'Launched the first Montessori center in Gilgit with 9 young students, introducing progressive early childhood learning methodologies and a vision for inclusive community welfare.',
                'key_achievement' => 'Pioneered early years Montessori education across Gilgit-Baltistan.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'year' => '2005',
                'year_badge' => '2005',
                'title' => 'Regional Expansion & Master Teacher Training Alliances',
                'summary' => 'Enrolment grew past 750 students across Gilgit-Baltistan.',
                'body' => 'Established formal partnerships with the Pakistan Montessori Association (PMA Karachi) and the International School of Islamabad (ISOI), training master educators and scaling capacity.',
                'key_achievement' => 'Standardized early learning curricula and trained hundreds of regional teachers.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'year' => '2010',
                'year_badge' => '2010',
                'title' => 'Pioneering Inclusive Education & Special Needs Integration',
                'summary' => 'Introduced community-based rehabilitation and special education programs.',
                'body' => 'Recognizing that neurodiverse children and persons with disabilities were excluded from schooling, MFF integrated clinical speech therapy, occupational therapy, and physiotherapy directly into classrooms.',
                'key_achievement' => "Established GB's first integrated special education and therapy model.",
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'year' => '2017',
                'year_badge' => '2017',
                'title' => 'Incorporation under Section 42 of Companies Act with SECP',
                'summary' => 'Officially registered as Mehnaz Fatima Foundation with SECP.',
                'body' => 'Transformed into Mehnaz Fatima Foundation (MFF) — registered under Section 42 with the Securities & Exchange Commission of Pakistan to broaden governance, transparency, and donor accountability.',
                'key_achievement' => 'Awarded formal non-profit corporate status with an independent board.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'year' => 'Today',
                'year_badge' => 'Today',
                'title' => 'State-of-the-Art Rehabilitation Centre & Inclusive High School',
                'summary' => 'Serving over 750+ children daily with specialized facilities.',
                'body' => 'Now operating a complete inclusive secondary school affiliated with AKU-EB alongside a premier State-of-the-Art Rehabilitation & Clinical Therapy Centre offering assistive diagnostics and therapies.',
                'key_achievement' => 'Over 25 years of recognized regional impact and community leadership.',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($milestones as $item) {
            HistoryMilestone::updateOrCreate(
                ['year' => $item['year']],
                $item
            );
        }

        // 2. Vision, Mission & Core Values Pillars
        $pillars = [
            [
                'type' => 'vision',
                'title' => 'Vision',
                'description' => 'A society where every child and person with a disability can reach their full potential through inclusive education and empowerment.',
                'badge' => 'Equal Opportunity for All',
                'icon' => 'heroicon-o-eye',
                'color' => '#EF7F2E',
                'items' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'type' => 'mission',
                'title' => 'Mission',
                'description' => 'To provide quality education and rehabilitation services that integrate inclusivity, compassion, and excellence at every level.',
                'badge' => 'Compassion & Excellence',
                'icon' => 'heroicon-o-shield-check',
                'color' => '#2AAC59',
                'items' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'type' => 'core_values',
                'title' => 'Core Values',
                'description' => 'Our core values underpin all pedagogical frameworks, therapeutic methods, and organizational relationships.',
                'badge' => 'Unwavering Ethical Principles',
                'icon' => 'heroicon-o-heart',
                'color' => '#EF7F2E',
                'items' => [
                    'Respect & Dignity',
                    'Neurodiversity & Inclusion',
                    'Innovation in Pedagogy',
                    'Integrity & Transparency',
                    'Collaborative Community',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($pillars as $pillar) {
            AboutPillar::updateOrCreate(
                ['type' => $pillar['type']],
                $pillar
            );
        }

        // 3. Accreditations
        $accreditations = [
            [
                'title' => 'Registered with Securities & Exchange Commission of Pakistan (SECP)',
                'acronym' => 'SECP',
                'badge' => 'Section 42 Non-Profit',
                'description' => 'Formally registered under Section 42 of the Companies Act, 2017 as a licensed non-profit company with regular external audits and annual filings.',
                'logo' => 'images/about/accreditation-secp.png',
                'website_url' => 'https://www.secp.gov.pk',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Certified by Pakistan Centre for Philanthropy (PCP)',
                'acronym' => 'PCP',
                'badge' => 'PCP Governance Certified',
                'description' => 'Certified for fulfilling rigorous national standards in organizational governance, financial management, and program delivery credibility.',
                'logo' => 'images/about/accreditation-pcp.png',
                'website_url' => 'https://www.pcp.org.pk',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Certification with Economic Affairs Division (EAD)',
                'acronym' => 'EAD',
                'badge' => 'EAD Bilateral Clearance',
                'description' => 'Authorized by the Government of Pakistan Economic Affairs Division to receive bilateral assistance, international grants, and CSR partnerships.',
                'logo' => 'images/about/accreditation-ead.png',
                'website_url' => 'https://www.ead.gov.pk',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Affiliated with Pakistan Montessori Association (PMA)',
                'acronym' => 'PMA',
                'badge' => 'PMA Montessori Standards',
                'description' => 'Recognized by PMA Karachi to ensure adherence to certified Maria Montessori pedagogy, continuous educator development, and early years excellence.',
                'logo' => 'images/about/accreditation-pma.png',
                'website_url' => 'https://www.pakistanmontessori.org',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Certified with Provincial Forum for Inclusive Education (GB)',
                'acronym' => 'PFIE',
                'badge' => 'Inclusive Education Advocacy',
                'description' => 'Core contributing partner to Gilgit-Baltistan provincial policy frameworks advocating inclusive classrooms and disability rights.',
                'logo' => 'images/about/accreditation-pfie.png',
                'website_url' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Affiliated with Aga Khan University Education Board (AKU-EB)',
                'acronym' => 'AKU-EB',
                'badge' => 'AKU-EB Academic Rigor',
                'description' => 'Partnered with AKU-EB for secondary examination standards, conceptual student assessments, teacher capacity building, and academic accreditation.',
                'logo' => 'images/about/accreditation-aku-eb.png',
                'website_url' => 'https://examinationboard.aku.edu',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($accreditations as $acc) {
            Accreditation::updateOrCreate(
                ['acronym' => $acc['acronym']],
                $acc
            );
        }

        // 4. Call to Action Banner
        CallToAction::updateOrCreate(
            ['name' => 'Transforming Lives Through Education'],
            [
                'badge_text' => 'Make A Difference',
                'heading' => 'Transforming Lives Through Education',
                'description' => "Your support can transform a child's future. Whether through donations, volunteering, or partnerships, every contribution creates lasting impact.",
                'primary_button_text' => 'Learn more',
                'primary_button_url' => '/#involved',
                'secondary_button_text' => 'Contact Us',
                'secondary_button_url' => '/#contact',
                'background_style' => 'mff_gradient',
                'display_pages' => ['all', 'about', 'home'],
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        // 5. About Page Settings (Hero, Introduction, Our Story, Section Headings)
        $settings = SiteSetting::current();
        $settings->update([
            'about_hero_title' => 'Shaping the Future of Young Minds',
            'about_hero_subtitle' => 'Nurturing inclusive education, therapeutic rehabilitation, and empowering children of all abilities in Gilgit-Baltistan since 1998.',
            'about_hero_breadcrumb_label' => 'Introduction',
            'about_intro_kicker' => 'INTRODUCTION',
            'about_intro_title' => 'About Mehnaz Fatima Foundation (MFF)',
            'about_intro_paragraph_1' => 'Mehnaz Fatima Foundation (MFF) is a not-for-profit organization dedicated to inclusive education, rehabilitation of persons with disabilities (PWDs), food security, emergency relief, and human resource development in Gilgit-Baltistan, Pakistan.',
            'about_intro_paragraph_2' => 'Since 1998, MFF has worked tirelessly to create opportunities for every child — especially those with special needs — to learn, grow, and thrive side-by-side in an inclusive, dignified environment.',
            'about_intro_badge_1_value' => 'Over 25 years',
            'about_intro_badge_1_label' => 'of continuous impact',
            'about_intro_badge_2_value' => '750+ Educated',
            'about_intro_badge_2_label' => 'students empowered',
            'about_intro_badge_3_value' => 'State-of-the-Art',
            'about_intro_badge_3_label' => 'Rehabilitation Centre',
            'about_intro_image_badge' => 'Registered Non-Profit • SECP Sec. 42',
            'about_intro_is_active' => true,
            'about_story_kicker' => 'OUR STORY / JOURNEY',
            'about_story_title' => 'From a Small Montessori to a Regional Movement',
            'about_story_image_badge' => 'Est. 1998 • Gilgit, Gilgit-Baltistan',
            'about_story_milestones' => [
                [
                    'era' => '1998',
                    'bold_text' => 'Founded as Mehnaz Fatima Educational & Welfare Organization (MFEWO)',
                    'description' => '— launched the first Montessori-based Early Childhood Development (ECD) program in Gilgit.',
                    'color' => 'orange',
                ],
                [
                    'era' => '2000s',
                    'bold_text' => 'Expanded from 9 to over 750 students;',
                    'description' => 'established teacher training partnerships with the Pakistan Montessori Association (Karachi) and International School of Islamabad (ISOI).',
                    'color' => 'green',
                ],
                [
                    'era' => '2010–17',
                    'bold_text' => 'Introduced community-based support and specialized education',
                    'description' => 'for persons with special needs, making therapy an integral part of everyday learning.',
                    'color' => 'orange',
                ],
                [
                    'era' => '2017',
                    'bold_text' => 'Transformed into Mehnaz Fatima Foundation (MFF)',
                    'description' => '— registered under Section 42 with SECP to broaden its mission, governance, and institutional accountability.',
                    'color' => 'green',
                ],
                [
                    'era' => 'Today',
                    'bold_text' => 'Operating an inclusive high school,',
                    'description' => 'a "State of the Art" Rehabilitation Centre, and comprehensive community rehabilitation programs across Gilgit-Baltistan.',
                    'color' => 'orange',
                ],
            ],
            'about_story_is_active' => true,
            'about_history_kicker' => 'OUR HISTORY',
            'about_history_title' => "Here's our story",
            'about_history_subtitle' => 'Explore key milestones that shaped Mehnaz Fatima Foundation from its humble beginnings in 1998 to a premier regional institution.',
            'about_history_is_active' => true,
            'about_values_kicker' => 'Vision, Mission & Core Value',
            'about_values_title' => 'Guiding Principles Behind Every Smile',
            'about_values_subtitle' => 'Rooted in dignity, compassion, and excellence, our pillars ensure that every child reaches their highest potential.',
            'about_values_is_active' => true,
            'about_accreditations_kicker' => 'OUR ACHIEVEMENTS & ACCREDITATIONS',
            'about_accreditations_title' => 'Our Achievements & Accreditations',
            'about_accreditations_subtitle' => 'Mehnaz Fatima Foundation is rigorously accredited and endorsed by provincial, national, and international governance bodies.',
            'about_accreditations_is_active' => true,
        ]);
    }
}
