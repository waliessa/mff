<?php

namespace Database\Seeders;

use App\Models\Download;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DownloadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dummyPdfContent = "%PDF-1.4\n1 0 obj\n<< /Title (Mehnaz Fatima Foundation Official Document) >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";

        $records = [
            [
                'title' => 'Student Admission Application Form 2026–2027',
                'slug' => 'student-admission-application-form-2026-2027',
                'category' => Download::CATEGORY_ADMISSION,
                'description' => 'Official registration form for new admissions across Early Intervention, Inclusive Primary, and Middle School sections.',
                'file_name' => 'mff-admission-application-form-2026-2027.pdf',
                'file_extension' => 'pdf',
                'file_size' => 482000,
                'version' => '2026–2027',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Tuition & Therapy Fee Concession Application Form',
                'slug' => 'tuition-therapy-fee-concession-application-form',
                'category' => Download::CATEGORY_ADMISSION,
                'description' => 'Need-based financial aid and scholarship assessment form for inclusive education and rehabilitation therapy services.',
                'file_name' => 'mff-fee-concession-scholarship-form.pdf',
                'file_extension' => 'pdf',
                'file_size' => 312000,
                'version' => 'v2.4',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Employment Application Form — Teaching & Special Educators',
                'slug' => 'employment-application-form-teaching-special-educators',
                'category' => Download::CATEGORY_JOB,
                'description' => 'Standard recruitment application for academic faculty, inclusive teachers, shadow teachers, and subject specialists.',
                'file_name' => 'mff-teaching-faculty-job-application-form.pdf',
                'file_extension' => 'pdf',
                'file_size' => 540000,
                'version' => 'v2026.1',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Allied Health & Therapy Professional Job Application Form',
                'slug' => 'allied-health-therapy-professional-job-application-form',
                'category' => Download::CATEGORY_JOB,
                'description' => 'Job application for speech therapists, occupational therapists, physiotherapists, and developmental psychologists.',
                'file_name' => 'mff-allied-health-clinical-application-form.pdf',
                'file_extension' => 'pdf',
                'file_size' => 495000,
                'version' => 'v2026.1',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Volunteer & Community Engagement Registration Form',
                'slug' => 'volunteer-community-engagement-registration-form',
                'category' => Download::CATEGORY_JOB,
                'description' => 'Application form for voluntary service, student internship placements, and university community outreach programs.',
                'file_name' => 'mff-volunteer-internship-application-form.pdf',
                'file_extension' => 'pdf',
                'file_size' => 280000,
                'version' => '2026',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Student Medical History & Assistive Device Registration Form',
                'slug' => 'student-medical-history-assistive-device-registration-form',
                'category' => Download::CATEGORY_ACADEMIC,
                'description' => 'Required health record documentation, dietary protocols, and specialized mobility or sensory aid declaration.',
                'file_name' => 'mff-student-medical-assistive-form.pdf',
                'file_extension' => 'pdf',
                'file_size' => 365000,
                'version' => '2026',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'title' => 'Student Leave & Medical Absence Declaration Form',
                'slug' => 'student-leave-medical-absence-declaration-form',
                'category' => Download::CATEGORY_ACADEMIC,
                'description' => 'Parental leave notification form for planned medical leaves, clinical therapy appointments, or extended absence.',
                'file_name' => 'mff-student-leave-absence-form.pdf',
                'file_extension' => 'pdf',
                'file_size' => 220000,
                'version' => '2026',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'title' => 'Child Safeguarding & Protection Policy Framework',
                'slug' => 'child-safeguarding-protection-policy-framework',
                'category' => Download::CATEGORY_CIRCULAR,
                'description' => 'Foundation-wide zero-tolerance safeguarding framework, code of conduct, and reporting protocols for all personnel.',
                'file_name' => 'mff-child-safeguarding-policy-2026.pdf',
                'file_extension' => 'pdf',
                'file_size' => 1250000,
                'version' => 'Edition 4',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'title' => 'Annual Academic Calendar & Term Dates Circular 2026–2027',
                'slug' => 'annual-academic-calendar-term-dates-circular-2026-2027',
                'category' => Download::CATEGORY_CIRCULAR,
                'description' => 'Comprehensive schedule of term examinations, rehabilitation assessments, parent consultations, and official holidays.',
                'file_name' => 'mff-academic-calendar-2026-2027.pdf',
                'file_extension' => 'pdf',
                'file_size' => 640000,
                'version' => '2026–2027',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'title' => 'Tender Document: Specialized Sensory & Assistive Classroom Equipment',
                'slug' => 'tender-document-specialized-sensory-assistive-classroom-equipment',
                'category' => Download::CATEGORY_PROCUREMENT,
                'description' => 'Public procurement invitation for sealed bids regarding ergonomic inclusive classroom furniture and therapy apparatus.',
                'file_name' => 'mff-tender-sensory-assistive-equipment-2026.pdf',
                'file_extension' => 'pdf',
                'file_size' => 890000,
                'version' => 'TD-2026/03',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($records as $record) {
            $filePath = 'downloads/'.$record['file_name'];
            if (! Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->put($filePath, $dummyPdfContent);
            }

            Download::updateOrCreate(
                ['slug' => $record['slug']],
                array_merge($record, ['file_path' => $filePath])
            );
        }
    }
}
