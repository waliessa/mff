<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Dr. Zeba Asisali Rasmussen',
                'slug' => 'dr-zeba-asisali-rasmussen',
                'category' => TeamMember::CATEGORY_PATRONS,
                'categories' => [
                    TeamMember::CATEGORY_PATRONS,
                    TeamMember::CATEGORY_BOARD,
                    TeamMember::CATEGORY_FOUNDING,
                ],
                'designation' => 'Patron & Chairperson',
                'role_badges' => [
                    TeamMember::CATEGORY_PATRONS => 'Patron',
                    TeamMember::CATEGORY_BOARD => 'Chairperson',
                    TeamMember::CATEGORY_FOUNDING => 'Founding member',
                ],
                'department' => 'Pediatrics & Executive Governance',
                'summary' => 'Zeba is a dedicated pediatrician committed to improving child health outcomes in Gilgit-Baltistan.',
                'bio' => '<p><strong>Dr. Zeba Asisali Rasmussen</strong> is an internationally recognized pediatrician, child health researcher, and founding patron of the Mehnaz Fatima Foundation. With over three decades of clinical leadership, academic research, and grassroots humanitarian service across Gilgit-Baltistan and internationally, she has championed integrated child health, early developmental screening, and specialized therapies for neurodivergent children.</p><p>As Chairperson of the MFF Board of Directors, Dr. Zeba provides strategic vision, oversees governance excellence, and spearheads partnerships with global pedagogical and medical institutions to bring state-of-the-art rehabilitation and inclusive learning methodologies to underserved communities in northern Pakistan.</p>',
                'qualifications' => 'MD, Pediatrics & Global Health, Harvard Medical School Fellow',
                'email' => 'zeba.rasmussen@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => 'https://twitter.com',
                'website_url' => null,
                'expertise_areas' => ['Pediatrics', 'Early Childhood Health', 'Inclusive Pedagogies', 'Global Health Policy'],
                'achievements' => [
                    'Founded first integrated Montessori & therapy model in Gilgit-Baltistan',
                    'Uplifted health & educational outcomes for over 10,000+ regional children',
                    'Published clinical research on developmental screening in mountainous communities',
                ],
                'sort_order' => 1,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Mr. Steve Rasmussen',
                'slug' => 'mr-steve-rasmussen',
                'category' => TeamMember::CATEGORY_PATRONS,
                'categories' => [
                    TeamMember::CATEGORY_PATRONS,
                ],
                'designation' => 'Patron',
                'role_badges' => [
                    TeamMember::CATEGORY_PATRONS => 'Patron',
                ],
                'department' => 'Community Development & Strategy',
                'summary' => 'Steve is a dedicated supporter of inclusive education and community development initiatives.',
                'bio' => '<p><strong>Mr. Steve Rasmussen</strong> has dedicated over 30 years to community-driven regional development, rural poverty alleviation, and civil society governance across northern Pakistan. As an esteemed Patron of the Mehnaz Fatima Foundation, his mentorship has been instrumental in shaping MFF’s sustainable institutional governance, cross-sector development alliances, and community trust.</p><p>His advisory guidance steers MFF’s capacity expansion, infrastructure resilience, and community-embedded educational models.</p>',
                'qualifications' => 'MA, Rural Development & Public Administration',
                'email' => 'steve.rasmussen@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => null,
                'website_url' => null,
                'expertise_areas' => ['Community Development', 'Institutional Strategy', 'Non-profit Governance'],
                'achievements' => [
                    'Pioneered grassroots rural support programs across northern Pakistan',
                    'Advisor to international humanitarian and educational development consortiums',
                ],
                'sort_order' => 2,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Dr. Aziz Ali Mohammad',
                'slug' => 'dr-aziz-ali-mohammad',
                'category' => TeamMember::CATEGORY_PATRONS,
                'categories' => [
                    TeamMember::CATEGORY_PATRONS,
                ],
                'designation' => 'Patron',
                'role_badges' => [
                    TeamMember::CATEGORY_PATRONS => 'Patron',
                ],
                'department' => 'Pedagogy & Early Childhood Education',
                'summary' => 'Dr. Aziz is a leading expert in early childhood education and inclusive practices.',
                'bio' => '<p><strong>Dr. Aziz Ali Mohammad</strong> is a distinguished scholar and educationalist specializing in early childhood development, teacher education frameworks, and inclusive pedagogical reform. He has authored several landmark curricula and guidance manuals designed to integrate differently-abled children into mainstream classrooms.</p><p>As Patron of MFF, Dr. Aziz guides our Teacher Training Institute and Academic Oversight Committee to maintain progressive, student-centered learning methodologies.</p>',
                'qualifications' => 'Ph.D., Early Childhood Pedagogy & Teacher Education',
                'email' => 'aziz.ali@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => null,
                'website_url' => null,
                'expertise_areas' => ['Early Childhood Development', 'Inclusive Classrooms', 'Teacher Mentorship'],
                'achievements' => [
                    'Trained over 1,500+ educators across Gilgit-Baltistan and Chitral',
                    'Key architect of MFF’s specialized inclusive curriculum',
                ],
                'sort_order' => 3,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Dr. Afreenish Hassan',
                'slug' => 'dr-afreenish-hassan',
                'category' => TeamMember::CATEGORY_BOARD,
                'categories' => [
                    TeamMember::CATEGORY_BOARD,
                    TeamMember::CATEGORY_FOUNDING,
                ],
                'designation' => 'Director',
                'role_badges' => [
                    TeamMember::CATEGORY_BOARD => 'Director',
                    TeamMember::CATEGORY_FOUNDING => 'Founding member',
                ],
                'department' => 'Academic Quality Assurance',
                'summary' => 'Afreenish is dedicated to promoting quality education and innovative programs.',
                'bio' => '<p><strong>Dr. Afreenish Hassan</strong> serves as a Director on the Board of Mehnaz Fatima Foundation and is one of its visionary Founding Members. Her lifelong commitment to educational equality has driven modern pedagogical standards, formative assessment practices, and STEM integration for young learners of all abilities.</p><p>She champions institutional partnerships and continuous professional development for MFF’s multidisciplinary teaching and clinical staff.</p>',
                'qualifications' => 'Ph.D., Educational Leadership & Innovation',
                'email' => 'afreenish.hassan@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => null,
                'website_url' => null,
                'expertise_areas' => ['Educational Quality Assurance', 'Curriculum Innovation', 'Inclusive Pedagogy'],
                'achievements' => [
                    'Co-founded MFF in 2008 with a vision for community-led inclusive education',
                    'Spearheaded international curriculum accreditations and assessment frameworks',
                ],
                'sort_order' => 4,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Mr. Aqueel E. Merchant',
                'slug' => 'mr-aqueel-e-merchant',
                'category' => TeamMember::CATEGORY_BOARD,
                'categories' => [
                    TeamMember::CATEGORY_BOARD,
                    TeamMember::CATEGORY_FOUNDING,
                ],
                'designation' => 'Director',
                'role_badges' => [
                    TeamMember::CATEGORY_BOARD => 'Director',
                    TeamMember::CATEGORY_FOUNDING => 'Founding member',
                ],
                'department' => 'Finance & Governance Oversight',
                'summary' => 'Aqueel is dedicated to fostering community growth and sustainable development.',
                'bio' => '<p><strong>Mr. Aqueel E. Merchant</strong> is an experienced corporate governance expert and financial strategist with deep roots in social enterprise and philanthropic management. As a Director and Founding Member, he oversees fiscal transparency, audit compliance, and endowment sustainability.</p><p>His stewardship has ensured that MFF maintains the highest ratings for financial integrity and donor accountability under SECP and Pakistan Centre for Philanthropy (PCP) standards.</p>',
                'qualifications' => 'FCA, Corporate Governance & Strategic Finance',
                'email' => 'aqueel.merchant@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => null,
                'website_url' => null,
                'expertise_areas' => ['Financial Stewardship', 'Sustainable Endowment', 'Corporate Governance'],
                'achievements' => [
                    'Achieved 100% clean audits across MFF’s operating history',
                    'Engineered MFF’s long-term scholarship and community reserve fund',
                ],
                'sort_order' => 5,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Ms. Sonia Malik',
                'slug' => 'ms-sonia-malik',
                'category' => TeamMember::CATEGORY_BOARD,
                'categories' => [
                    TeamMember::CATEGORY_BOARD,
                    TeamMember::CATEGORY_FOUNDING,
                ],
                'designation' => 'Director',
                'role_badges' => [
                    TeamMember::CATEGORY_BOARD => 'Director',
                    TeamMember::CATEGORY_FOUNDING => 'Founding member',
                ],
                'department' => 'Gender Inclusion & Community Outreach',
                'summary' => 'Sonia champions gender equality and empowerment through community-led initiatives.',
                'bio' => '<p><strong>Ms. Sonia Malik</strong> is a prominent advocate for women’s social empowerment, inclusive education access for young girls, and disability rights in northern Pakistan. As a Director and Founding Member, Sonia leads MFF’s community liaison and parent engagement councils.</p><p>She has established grassroots support circles that break cultural taboos surrounding disabilities and encourage early intervention for neurodivergent girls.</p>',
                'qualifications' => 'MS, Social Policy & Inclusive Development',
                'email' => 'sonia.malik@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => null,
                'website_url' => null,
                'expertise_areas' => ['Gender Inclusion', 'Parent Advocacy', 'Community Mobilization'],
                'achievements' => [
                    'Established parent-educator advocacy networks across 4 districts',
                    'Advocated for parity in therapy access for rural female students',
                ],
                'sort_order' => 6,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Mr. Nadeem Raza',
                'slug' => 'mr-nadeem-raza',
                'category' => TeamMember::CATEGORY_BOARD,
                'categories' => [
                    TeamMember::CATEGORY_BOARD,
                    TeamMember::CATEGORY_FOUNDING,
                ],
                'designation' => 'Director',
                'role_badges' => [
                    TeamMember::CATEGORY_BOARD => 'Director',
                    TeamMember::CATEGORY_FOUNDING => 'Founding member',
                ],
                'department' => 'Public Health & Rural Rehabilitation',
                'summary' => 'Nadeem has a wealth of experience in community-led development and health initiatives.',
                'bio' => '<p><strong>Mr. Nadeem Raza</strong> brings over two decades of experience in public health systems, rural developmental interventions, and medical logistics. A Director and Founding Member of MFF, Nadeem oversees the Foundation’s regional therapy satellite screening camps and clinical supply chains.</p><p>His operational expertise ensures that mobile screening units and assistive devices reach families in the most remote valleys of Gilgit-Baltistan.</p>',
                'qualifications' => 'MPH, Public Health & Health Systems Management',
                'email' => 'nadeem.raza@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => null,
                'website_url' => null,
                'expertise_areas' => ['Public Health Systems', 'Rural Outreach', 'Medical Logistics'],
                'achievements' => [
                    'Led over 50 regional mobile screening camps across Gilgit-Baltistan',
                    'Coordinated procurement of specialized sensory and occupational therapy equipment',
                ],
                'sort_order' => 7,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Dr. Kamal Choudhry',
                'slug' => 'dr-kamal-choudhry',
                'category' => TeamMember::CATEGORY_BOARD,
                'categories' => [
                    TeamMember::CATEGORY_BOARD,
                    TeamMember::CATEGORY_FOUNDING,
                ],
                'designation' => 'Director',
                'role_badges' => [
                    TeamMember::CATEGORY_BOARD => 'Director',
                    TeamMember::CATEGORY_FOUNDING => 'Founding member',
                ],
                'department' => 'Psychology & Mental Health Research',
                'summary' => 'Kamal is a renowned researcher focusing on mental health in adolescents, driven to enhance psychological support services.',
                'bio' => '<p><strong>Dr. Kamal Choudhry</strong> is a clinical researcher, psychologist, and senior mental health advisor. A Director and Founding Member of MFF, he oversees behavioral therapy protocols, psychosocial counseling programs, and adolescent transition initiatives.</p><p>His clinical research provides empirical foundations for MFF’s behavioral interventions, anti-bullying policies, and inclusive psychological frameworks.</p>',
                'qualifications' => 'Ph.D., Clinical Psychology & Cognitive Neurosciences',
                'email' => 'kamal.choudhry@mehnazfatima.org',
                'phone' => '+92 (5811) 455-200',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => null,
                'website_url' => null,
                'expertise_areas' => ['Adolescent Mental Health', 'Behavioral Therapy', 'Cognitive Neurosciences'],
                'achievements' => [
                    'Developed MFF’s psychosocial screening framework for neurodivergent youth',
                    'Author of peer-reviewed studies on adolescent coping in mountainous regions',
                ],
                'sort_order' => 8,
                'is_active' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($members as $data) {
            TeamMember::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
