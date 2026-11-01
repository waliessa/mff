<?php

namespace Database\Seeders;

use App\Models\CustomPage;
use Illuminate\Database\Seeder;

class CustomPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Admissions & Inclusive Enrollment Guidelines',
                'slug' => 'admissions-guidelines',
                'subtitle' => 'Comprehensive information on our merit criteria, specialized needs assessment, and enrollment procedures.',
                'template' => 'right-sidebar',
                'content' => '<h2>Welcome to MFF Inclusive Admissions</h2>
<p>Mehnaz Fatima Foundation believes every child deserves access to dignified, high-quality, and compassionate education regardless of their physical, sensory, or developmental capabilities. Our admissions process is designed to understand each learner individually, identifying strengths, therapeutic requirements, and specialized accommodations.</p>
<h3>1. Eligibility & Age Criteria</h3>
<p>We welcome children from early childhood (Montessori age 2.5+) through senior secondary education. For our inclusive education and therapeutic rehabilitation streams, a comprehensive screening is conducted by our multidisciplinary pediatric team.</p>
<h3>2. Required Documentation</h3>
<p>Parents and legal guardians must submit student birth verification, immunization records, prior academic records (if transferring), and any clinical developmental diagnostics or therapeutic assessments.</p>
<h3>3. Tuition & Need-Based Scholarships</h3>
<p>Financial constraints must never hinder a child’s education. MFF offers comprehensive need-based tuition waivers, free assistive devices, and transportation subsidies for deserving families across Gilgit-Baltistan.</p>',
                'sidebar_content' => '<h4>Admissions Office</h4>
<p class="text-xs">Mon – Fri: 8:00 AM – 3:00 PM<br>Email: admissions@mehnazfatima.org<br>Helpline: +92 (5811) 455-200</p>',
                'sidebar_widgets' => ['file_download', 'contact_card', 'recent_updates'],
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1600&q=80',
                'file_attachment' => 'pages/attachments/XtwciiMriLG4qDTraqReBZpXdMJYVkiFJ9w893tU.pdf',
                'file_attachment_label' => 'Download Admission Form & Prospectus (PDF)',
                'appended_components' => ['impact_metrics', 'latest_updates', 'newsletter'],
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 1,
            ],
            [
                'title' => 'Child Safeguarding & Protection Policy',
                'slug' => 'child-safeguarding-policy',
                'subtitle' => 'Our institutional commitment to maintaining a zero-tolerance environment against abuse, neglect, and discrimination.',
                'template' => 'left-sidebar',
                'content' => '<h2>Zero Tolerance Child Protection Commitment</h2>
<p>At Mehnaz Fatima Foundation, the safety, emotional dignity, and physical protection of all children under our care is our highest non-negotiable priority. Our Child Safeguarding Framework adheres to both national laws and international standards established by the UN Convention on the Rights of the Child (UNCRC).</p>
<h3>Scope of Policy</h3>
<p>This policy applies to all staff members, volunteers, contracted service providers, governing board trustees, visitors, and partner organization representatives interacting with our school campuses, clinics, and community outreach hubs.</p>
<h3>Reporting Mechanism & Confidentiality</h3>
<p>MFF maintains an independent, strictly confidential safeguarding committee. Any incident or reasonable suspicion of misconduct can be reported directly to our safeguarding officer via our dedicated helpline or secure email.</p>',
                'sidebar_content' => '<h4>Safeguarding Committee</h4>
<p class="text-xs">Confidential Reporting Desk<br>Direct Email: safeguard@mehnazfatima.org<br>Toll-Free Helpline: 0800-SAFE-MFF</p>',
                'sidebar_widgets' => ['quick_links', 'contact_card'],
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80',
                'file_attachment' => null,
                'file_attachment_label' => null,
                'appended_components' => ['contact_form', 'partners_slider'],
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 2,
            ],
            [
                'title' => 'Institutional Strategic Vision & Roadmap 2030',
                'slug' => 'strategic-roadmap-2030',
                'subtitle' => 'Guiding our decade of growth: Expanding inclusive regional hubs, digital therapy access, and vocational autonomy.',
                'template' => 'full-page',
                'content' => '<h2>Architecting Inclusive Futures Across Gilgit-Baltistan</h2>
<p>Since our founding in 2008, Mehnaz Fatima Foundation has grown from a humble facility supporting 9 children into northern Pakistan’s premier integrated education and therapeutic institution, directly uplifting over 750 students annually.</p>
<h3>Strategic Pillar 1: Regional Outreach Satellites</h3>
<p>Establishing decentralized community screening and therapy units in remote valleys across Hunza, Nagar, Ghizer, and Baltistan, ensuring geographical barriers do not prevent early developmental intervention.</p>
<h3>Strategic Pillar 2: Assistive Technology & Tele-Therapy</h3>
<p>Equipping our speech, occupational, and physical therapy departments with modern assistive communication tools, digital tracking portals, and remote tele-consultation capabilities for rural families.</p>
<h3>Strategic Pillar 3: Vocational Autonomy & Economic Inclusion</h3>
<p>Launching youth vocational training workshops, agricultural cooperatives, and IT digital skills cohorts to transition neurodivergent and differently-abled young adults into independent livelihood opportunities.</p>',
                'sidebar_content' => null,
                'sidebar_widgets' => [],
                'image' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1200&q=80',
                'breadcrumb_image' => 'https://images.unsplash.com/photo-1460518451285-97b6aa326961?auto=format&fit=crop&w=1600&q=80',
                'file_attachment' => null,
                'file_attachment_label' => null,
                'appended_components' => ['impact_metrics', 'impact_stories', 'latest_updates', 'newsletter'],
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 3,
            ],
        ];

        foreach ($pages as $page) {
            CustomPage::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
