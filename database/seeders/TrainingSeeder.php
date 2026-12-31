<?php

namespace Database\Seeders;

use App\Enums\TrainingSection;
use App\Models\Training;
use App\Models\TrainingSetting;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TrainingSetting::current();

        $records = [
            // =========================================================================
            // 1A. RECENT SESSIONS AT MFF — LED BY THE MFF TEAM
            // =========================================================================
            [
                'section' => TrainingSection::RecentMff,
                'slug' => 'supporting-children-with-speech-and-hearing-challenges',
                'title' => 'Supporting Children with Speech and Hearing Challenges',
                'facilitator' => 'Miss Karishma, Speech Pathologist',
                'audience' => 'For Primary and Middle Section teachers',
                'description' => "<p>Practical strategies for supporting children with speech difficulties, including children with cochlear implants, so that they learn comfortably alongside their peers. Supported by Ma'am Samida (Rehab Coordinator), Ma'am Shahila (ECD Section Head) and Miss Hoor Afzal.</p>",
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'section' => TrainingSection::RecentMff,
                'slug' => 'formative-assessment-classroom-techniques-facts-and-e-portfolios',
                'title' => 'Formative Assessment Classroom Techniques (FACTs) and e-Portfolios',
                'facilitator' => 'Ms. Ruby Bano, Senior Section Head (Secondary)',
                'description' => "<p>Practical classroom assessment techniques for more effective learning, and how to create and maintain e-Portfolios to track students' progress.</p>",
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'section' => TrainingSection::RecentMff,
                'slug' => 'lms-orientation-for-parents-of-grade-3',
                'title' => 'LMS Orientation for Parents of Grade 3',
                'facilitator' => 'Led by Ms. Hoor Afzal (Section Head), with Mr. Liaqat and Ms. Sonober (Computer Teachers)',
                'audience' => 'Parents of Grade 3',
                'description' => "<p>How learning through the Learning Management System works, how parents can follow their child's progress and how they can support learning at home.</p>",
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'section' => TrainingSection::RecentMff,
                'slug' => 'new-staff-orientation',
                'title' => 'New Staff Orientation',
                'facilitator' => 'Led by Ms. Madiha (HR), with Mr. Rustam (Finance Director) and Ms. Tahira (CEO)',
                'audience' => 'New MFF Staff',
                'description' => '<p>Introduced new staff to policies, workplace practices, employee facilities, roles and responsibilities, the code of conduct and the culture of MFF.</p>',
                'is_featured' => false,
                'sort_order' => 4,
            ],

            // =========================================================================
            // 1B. RECENT SESSIONS AT MFF — WITH GUEST EXPERTS AND PARTNERS
            // =========================================================================
            [
                'section' => TrainingSection::RecentPartner,
                'slug' => 'launch-of-project-based-learning-pbl',
                'title' => 'Launch of Project-Based Learning (PBL)',
                'partner_or_institute' => 'AKU-EB and The Asia Foundation collaboration, under the Primary and Middle School Programmes',
                'audience' => 'Primary & Middle School Teachers (+6 participants from Right Step High School, Danyore)',
                'description' => '<p>Orientation to prepare teachers for classroom projects that build critical thinking, creativity, collaboration and communication. Six participants from Right Step High School, Danyore, also joined.</p>',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'section' => TrainingSection::RecentPartner,
                'slug' => 'inclusive-education-and-autism',
                'title' => 'Inclusive Education and Autism',
                'facilitator' => 'Dr. Laurel Kietzman, Emergency Room Physician and parent of a child with autism',
                'audience' => 'For the Rehabilitation Team, staff and selected teachers',
                'description' => '<p>Understanding the needs of children on the autism spectrum and practical ways to support their learning, participation and development in inclusive classrooms.</p>',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'section' => TrainingSection::RecentPartner,
                'slug' => 'pakistan-sign-language-two-day-visit',
                'title' => 'Pakistan Sign Language (two-day visit)',
                'facilitator' => 'Mr. Daniel Marc, Director, Pakistan Sign Language (PSL)',
                'partner_or_institute' => 'Pakistan Sign Language (PSL)',
                'audience' => 'For the Rehabilitation Team and Management',
                'period' => 'Two-day visit',
                'description' => '<p>Training in Pakistan Sign Language, awareness of the Deaf community in Pakistan, and the importance of communication and inclusion.</p>',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'section' => TrainingSection::RecentPartner,
                'slug' => 'self-awareness-and-effective-leadership-two-days',
                'title' => 'Self-Awareness and Effective Leadership (two days)',
                'facilitator' => 'Mr. Amjad Ali',
                'audience' => 'For the Senior Management Team',
                'period' => 'Two days',
                'description' => '<p>Day one: self-awareness, strengths, areas for improvement and emotional intelligence. Day two: leading teams, problem-solving, constructive feedback and contributing to the vision and mission.</p>',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'section' => TrainingSection::RecentPartner,
                'slug' => 'visual-impairment-and-low-vision-education',
                'title' => 'Visual Impairment and Low Vision Education',
                'description' => '<p>Classroom accommodations such as lighting, seating, visual aids and personalised teaching; the importance of diagnosis by an ophthalmologist and of functional vision assessment; and the role of occupational therapists and other specialists in individual support.</p>',
                'is_featured' => false,
                'sort_order' => 5,
            ],

            // =========================================================================
            // 2. LONG TRAINING PROGRAMMES (USUALLY 9 TO 12 MONTHS)
            // =========================================================================
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2007-fozia-khwaja',
                'period' => '2007',
                'participant_name' => 'Ms. Fozia Khwaja',
                'title' => 'Intellectual disability',
                'partner_or_institute' => 'Amin Maktab, Lahore',
                'remarks' => 'Also 3 months at MFM',
                'sort_order' => 1,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2007-yasmeen-bano',
                'period' => '2007',
                'participant_name' => 'Ms. Yasmeen Bano',
                'title' => 'Intellectual disability',
                'partner_or_institute' => 'Amin Maktab, Lahore',
                'remarks' => 'Also 3 months at MFM',
                'sort_order' => 2,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2007-08-nahida-aman',
                'period' => '2007-08',
                'participant_name' => 'Ms. Nahida Aman',
                'title' => 'Grade 3',
                'partner_or_institute' => 'ISOI',
                'remarks' => 'Also 3 months at MFM',
                'sort_order' => 3,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2007-08-shehla-bano',
                'period' => '2007-08',
                'participant_name' => 'Ms. Shehla Bano',
                'title' => 'Grade 4',
                'partner_or_institute' => 'ISOI',
                'remarks' => 'Montessori Diploma, London Montessori Islamabad',
                'sort_order' => 4,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2007-08-tahira-ali',
                'period' => '2007-08',
                'participant_name' => 'Ms. Tahira Ali',
                'title' => 'Grade 5',
                'partner_or_institute' => 'ISOI',
                'remarks' => 'Also 3 months at MFM',
                'sort_order' => 5,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2008-09-rozina-bano',
                'period' => '2008-09',
                'participant_name' => 'Ms. Rozina Bano',
                'title' => 'KG 1',
                'partner_or_institute' => 'ISOI',
                'remarks' => null,
                'sort_order' => 6,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2008-09-maryum-islam',
                'period' => '2008-09',
                'participant_name' => 'Ms. Maryum Islam',
                'title' => 'KG 2',
                'partner_or_institute' => 'ISOI',
                'remarks' => 'Teacher in Montessori',
                'sort_order' => 7,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2008-09-yasmeen-zafar',
                'period' => '2008-09',
                'participant_name' => 'Ms. Yasmeen Zafar',
                'title' => 'Grade 5',
                'partner_or_institute' => 'ISOI',
                'remarks' => 'Also 3 months at MFM',
                'sort_order' => 8,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2009-10-tasneem-ara',
                'period' => '2009-10',
                'participant_name' => 'Ms. Tasneem Ara',
                'title' => 'KG 2 & Grade 1',
                'partner_or_institute' => 'ISOI',
                'remarks' => 'High Scope teacher at MFM',
                'sort_order' => 9,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2009-10-shahida-sultan',
                'period' => '2009-10',
                'participant_name' => 'Ms. Shahida Sultan',
                'title' => 'Grades 2 & 3',
                'partner_or_institute' => 'ISOI',
                'remarks' => '3 months at MFM',
                'sort_order' => 10,
            ],
            [
                'section' => TrainingSection::LongProgramme,
                'slug' => 'long-programme-2009-10-whole-school-improvement',
                'period' => 'Aug 2009 to May 2010',
                'participant_name' => 'All staff',
                'title' => 'Whole School Improvement Programme',
                'partner_or_institute' => 'PDCN',
                'remarks' => 'One-year training',
                'sort_order' => 11,
            ],

            // =========================================================================
            // 3. TEACHERS' EXPERIENCES: INTERNSHIPS AT ISOI
            // =========================================================================
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-jamila-akhter',
                'title' => 'Ms. Jamila Akhter',
                'participant_name' => 'Ms. Jamila Akhter',
                'period' => 'Grade 1',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned new teaching methods in an English-medium setting and attended ESL, French, Host Nation, IT and art classes.',
                    'Worked with children from many cultures; her confidence grew greatly.',
                ],
                'sort_order' => 1,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-salma-haji-baig',
                'title' => 'Ms. Salma Haji Baig',
                'participant_name' => 'Ms. Salma Haji Baig',
                'period' => 'August 2006 to June 2007',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned to respond to students according to their psychology and to explain difficult lessons in different ways.',
                    "Applied this in her MFM classroom and saw a noticeable improvement in children's work.",
                ],
                'sort_order' => 2,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-nosheen-bano',
                'title' => 'Ms. Nosheen Bano',
                'participant_name' => 'Ms. Nosheen Bano',
                'period' => 'Grade 4, one year',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned class management, child psychology and new activities to bring back to Gilgit.',
                    'Adjusting was hard at first; support from colleagues built her confidence. She valued the after-school activities.',
                ],
                'sort_order' => 3,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-tahira-ali',
                'title' => 'Ms. Tahira Ali',
                'participant_name' => 'Ms. Tahira Ali',
                'period' => 'Grades 5A and 5B, 2007-08',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned new maths methods, working with different learning needs, and classroom technology such as the Smartboard.',
                    'Improved her English, reading, computer and typing skills.',
                ],
                'sort_order' => 4,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-nahida-aman',
                'title' => 'Ms. Nahida Aman',
                'participant_name' => 'Ms. Nahida Aman',
                'period' => 'Grade 3, from August 2007',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Saw subject-based methods: dictionary skills, storybooks, science films, maths games and flash cards.',
                    'Improved computer skills and English; felt she would return a much stronger teacher.',
                ],
                'sort_order' => 5,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-shehla-bano',
                'title' => 'Ms. Shehla Bano',
                'participant_name' => 'Ms. Shehla Bano',
                'period' => 'Grade 4B, from August 2007',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Gained hands-on experience through experiments, surveys, discussions and educational films.',
                    'Was introduced to online classes; improved her English and computer skills.',
                ],
                'sort_order' => 6,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-maryum-islam',
                'title' => 'Ms. Maryum Islam',
                'participant_name' => 'Ms. Maryum Islam',
                'period' => 'KG 2, 2008-09',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned expressive story reading, phonics and teaching maths concepts with manipulatives instead of rote counting.',
                    'Improved spoken English and computer skills; planned to apply these methods at her school.',
                ],
                'sort_order' => 7,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-yasmeen-zafar',
                'title' => 'Ms. Yasmeen Zafar',
                'participant_name' => 'Ms. Yasmeen Zafar',
                'period' => 'Grades 5A and 5B',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned new approaches to maths problem-solving and supported science and social studies projects.',
                    'Saw technology used in learning; adapting was challenging but very rewarding.',
                ],
                'sort_order' => 8,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-rozina-bano',
                'title' => 'Ms. Rozina Bano',
                'participant_name' => 'Ms. Rozina Bano',
                'period' => 'KG 1',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned creative, subject-based classroom activities to use in Gilgit.',
                    'Improved her English and valued the after-school and specialist classes.',
                ],
                'sort_order' => 9,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-tasneem-ara',
                'title' => 'Ms. Tasneem Ara',
                'participant_name' => 'Ms. Tasneem Ara',
                'period' => 'Grade 1, from August 2009',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Learned to integrate subjects in lesson planning and to use varied activities and experiments on one topic.',
                    'Built computer skills and found the staff open and supportive.',
                ],
                'sort_order' => 10,
            ],
            [
                'section' => TrainingSection::IsoiInternship,
                'slug' => 'isoi-internship-ms-shahida-sultan',
                'title' => 'Ms. Shahida Sultan',
                'participant_name' => 'Ms. Shahida Sultan',
                'period' => 'Grade 3, from August 2009',
                'partner_or_institute' => 'International School of Islamabad (ISOI)',
                'highlights' => [
                    'Collected worksheets and learned new ways to teach addition and subtraction.',
                    'Improved computer skills with guidance from the computer teacher.',
                ],
                'sort_order' => 11,
            ],
        ];

        foreach ($records as $record) {
            Training::query()->updateOrCreate(
                ['slug' => $record['slug']],
                array_merge(['is_active' => true, 'is_featured' => false], $record)
            );
        }
    }
}
