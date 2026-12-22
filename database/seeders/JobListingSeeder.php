<?php

namespace Database\Seeders;

use App\Models\CareerSetting;
use App\Models\JobListing;
use Illuminate\Database\Seeder;

class JobListingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CareerSetting::current();

        $jobs = [
            [
                'title' => 'Special Education Teacher (Hearing & Speech)',
                'slug' => 'special-education-teacher-hearing-and-speech',
                'department' => 'Special Education',
                'employment_type' => 'Full-time',
                'location' => 'Main Campus, Jutial Gilgit',
                'experience_level' => '2-3 Years',
                'salary_range' => 'Market Competitive',
                'positions_count' => 2,
                'description' => '<p>Mehnaz Fatima Foundation is inviting applications from committed, compassionate, and qualified Special Education professionals to teach and mentor students with speech and hearing impairments within our inclusive educational framework.</p>',
                'responsibilities' => '<ul><li>Design, implement, and track Individualized Education Plans (IEPs) for enrolled students.</li><li>Utilize multisensory instruction, visual learning aids, and assistive technologies.</li><li>Collaborate closely with speech pathologists and parents to maximize educational and developmental progress.</li><li>Foster an empathetic, supportive, and inclusive classroom environment.</li></ul>',
                'requirements' => '<ul><li>Master’s or Bachelor’s degree (4 years) in Special Education or related pedagogical discipline.</li><li>Minimum 2 years of teaching experience with special needs children.</li><li>Demonstrated knowledge of inclusive educational methodologies and sign communication basics.</li><li>Fluency in Urdu and English; local languages (Shina/Burushaski) preferred.</li></ul>',
                'benefits' => 'Competitive salary structure, institutional continuous professional development, provident fund, medical coverage, and staff transport.',
                'how_to_apply' => 'Submit your updated CV, cover letter, and attested educational certificates to hro@mff.org.pk with the subject "Special Education Teacher". You may also submit in person at MFF Main Campus, Jutial Gilgit.',
                'application_email' => 'hro@mff.org.pk',
                'attachment_form_url' => null,
                'posted_date' => now()->subDays(7)->toDateString(),
                'closing_date' => now()->addDays(23)->toDateString(),
                'is_active' => true,
                'is_featured' => true,
                'status' => 'open',
                'auto_archive_on_close' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Pediatric Physiotherapist / Physical Rehab Specialist',
                'slug' => 'pediatric-physiotherapist-physical-rehab-specialist',
                'department' => 'Rehabilitation & Therapies',
                'employment_type' => 'Full-time',
                'location' => 'Rehab & Therapy Wing, Jutial Gilgit',
                'experience_level' => '1-2 Years',
                'salary_range' => 'PKR 75,000 - 100,000',
                'positions_count' => 1,
                'description' => '<p>MFF is seeking a motivated Pediatric Physiotherapist to join our state-of-the-art Rehabilitation & Physical Therapy Center, delivering specialized motor, neuromuscular, and physical therapy to children with diverse physical challenges.</p>',
                'responsibilities' => '<ul><li>Conduct comprehensive clinical assessments of pediatric physical disabilities and motor impairments.</li><li>Plan and administer targeted physical therapy sessions using sensory and mobility equipment.</li><li>Guide parents and primary caregivers in home exercise routines and posture management.</li><li>Maintain clinical evaluation records and periodic physical progress reports.</li></ul>',
                'requirements' => '<ul><li>Doctor of Physical Therapy (DPT) from an HEC-recognized university.</li><li>Valid registration with relevant clinical physical therapy councils.</li><li>Experience or focused clinical rotations in pediatric physical rehabilitation.</li><li>Empathetic communication and high dedication to child welfare.</li></ul>',
                'benefits' => 'Attractive remuneration, clinical training workshops, medical insurance, and a collaborative team environment.',
                'how_to_apply' => 'Send your resume along with DPT credentials to hro@mff.org.pk mentioning "Pediatric Physiotherapist" in the subject.',
                'application_email' => 'hro@mff.org.pk',
                'attachment_form_url' => null,
                'posted_date' => now()->subDays(4)->toDateString(),
                'closing_date' => now()->addDays(26)->toDateString(),
                'is_active' => true,
                'is_featured' => true,
                'status' => 'open',
                'auto_archive_on_close' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Early Childhood Development (ECD) Facilitator',
                'slug' => 'early-childhood-development-ecd-facilitator',
                'department' => 'Early Childhood Development',
                'employment_type' => 'Full-time',
                'location' => 'Main Campus, Jutial Gilgit',
                'experience_level' => '1-2 Years',
                'salary_range' => 'Market Competitive',
                'positions_count' => 2,
                'description' => '<p>Join our pioneering ECD program where children of diverse abilities learn, play, and grow side-by-side in high-engagement, nurturing environments.</p>',
                'responsibilities' => '<ul><li>Deliver activity-based learning modules focusing on cognitive, emotional, and social readiness.</li><li>Facilitate playful, exploratory activities that integrate children with special needs smoothly.</li><li>Observe and document developmental milestones in early literacy and numeracy.</li></ul>',
                'requirements' => '<ul><li>Bachelor’s degree in Education, Early Childhood Development, or Psychology.</li><li>Diploma or certification in Montessori / ECD teaching is highly desirable.</li><li>Pleasant personality, creative energy, and patience with young learners.</li></ul>',
                'benefits' => 'Supportive professional growth, friendly working atmosphere, and staff benefits.',
                'how_to_apply' => 'Email your CV to hro@mff.org.pk with "ECD Facilitator" as subject line.',
                'application_email' => 'hro@mff.org.pk',
                'attachment_form_url' => null,
                'posted_date' => now()->subDays(2)->toDateString(),
                'closing_date' => now()->addDays(35)->toDateString(),
                'is_active' => true,
                'is_featured' => false,
                'status' => 'open',
                'auto_archive_on_close' => true,
                'sort_order' => 3,
            ],
            // ARCHIVED / CLOSED VACANCIES (Past closing date)
            [
                'title' => 'Speech & Language Pathologist (Archived)',
                'slug' => 'speech-and-language-pathologist-archived',
                'department' => 'Rehabilitation & Therapies',
                'employment_type' => 'Full-time',
                'location' => 'Main Campus, Jutial Gilgit',
                'experience_level' => '2-3 Years',
                'salary_range' => 'Market Competitive',
                'positions_count' => 1,
                'description' => '<p>The Speech & Language Pathologist position provided diagnostic and therapeutic speech interventions for children facing communication barriers, articulation challenges, and cognitive-linguistic developmental delays.</p>',
                'responsibilities' => '<ul><li>Conducted speech therapy sessions and tailored articulation plans.</li><li>Integrated assistive communication boards and tech devices.</li></ul>',
                'requirements' => '<ul><li>MS/BS in Speech-Language Pathology / Hearing Sciences.</li><li>Proven clinical experience with children.</li></ul>',
                'benefits' => 'Market-based compensation, medical insurance, and professional training.',
                'how_to_apply' => 'Applications for this recruitment cycle are now closed.',
                'application_email' => 'hro@mff.org.pk',
                'attachment_form_url' => null,
                'posted_date' => now()->subMonths(2)->toDateString(),
                'closing_date' => now()->subDays(15)->toDateString(), // Passed closing date!
                'is_active' => true,
                'is_featured' => false,
                'status' => 'closed',
                'auto_archive_on_close' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Finance & Grants Officer (Archived)',
                'slug' => 'finance-and-grants-officer-archived',
                'department' => 'Finance & Accounts',
                'employment_type' => 'Contract',
                'location' => 'Gilgit, Gilgit-Baltistan',
                'experience_level' => '3+ Years',
                'salary_range' => 'Market Competitive',
                'positions_count' => 1,
                'description' => '<p>Overseeing project accounting, institutional financial audit documentation, and grant compliance for donor-supported inclusive education projects across Gilgit-Baltistan.</p>',
                'responsibilities' => '<ul><li>Managed book-keeping, financial audits, and donor grant tracking.</li><li>Ensured compliance with tax laws, regulatory bodies, and internal control policies.</li></ul>',
                'requirements' => '<ul><li>ACCA / M.Com / MBA in Finance from an accredited institution.</li><li>At least 3 years in non-profit or institutional accounting.</li></ul>',
                'benefits' => 'Competitive salary and project perks.',
                'how_to_apply' => 'This position was filled. Applications are closed.',
                'application_email' => 'hro@mff.org.pk',
                'attachment_form_url' => null,
                'posted_date' => now()->subMonths(4)->toDateString(),
                'closing_date' => now()->subMonth()->toDateString(), // Passed closing date!
                'is_active' => true,
                'is_featured' => false,
                'status' => 'archived',
                'auto_archive_on_close' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($jobs as $record) {
            JobListing::updateOrCreate(
                ['slug' => $record['slug']],
                $record
            );
        }
    }
}
