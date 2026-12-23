<?php

namespace Database\Seeders;

use App\Models\OrganogramNode;
use Illuminate\Database\Seeder;

class OrganogramNodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrganogramNode::query()->delete();

        // Tier 1: Patrons (Advisory box beside Board of Directors)
        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_PATRONS,
            'role' => 'Patrons',
            'name' => null,
            'members' => [
                ['name' => 'Dr. Zeba Rasmussen', 'role' => null],
                ['name' => 'Mrs. Sakina Mohammed', 'role' => null],
                ['name' => 'Mr. Stephen Rasmussen', 'role' => null],
                ['name' => '(Late) Azizali F. Mohammed', 'role' => null],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Tier 2: Board of Directors
        $bod = OrganogramNode::create([
            'tier' => OrganogramNode::TIER_BOD,
            'role' => 'Board of Directors',
            'name' => null,
            'members' => [
                ['name' => 'Dr. Zeba Azizali Rasmussen', 'role' => null],
                ['name' => 'Dr. Ahsan Ullah', 'role' => null],
                ['name' => 'Mr. Amjad Ali Arbab', 'role' => null],
                ['name' => 'Mr. Muzaffar Uddin', 'role' => null],
                ['name' => 'Dr. Afreenish Amir', 'role' => null],
                ['name' => 'Mr. Aqueel E. Merchant', 'role' => null],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Tier 3: CEO
        $ceo = OrganogramNode::create([
            'tier' => OrganogramNode::TIER_CEO,
            'role' => 'CEO',
            'name' => 'Ms. Tahira Sher',
            'parent_id' => $bod->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Tier 4: Branch Directors / Heads
        $directorFinance = OrganogramNode::create([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'Director Finance & Administration',
            'name' => 'Mr. Rustam Khan',
            'parent_id' => $ceo->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $principal = OrganogramNode::create([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'Principal',
            'name' => 'Ms. Nadia Bashir',
            'parent_id' => $ceo->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $rehabCoordinator = OrganogramNode::create([
            'tier' => OrganogramNode::TIER_DEPARTMENTS,
            'role' => 'Rehabilitation Coordinator',
            'name' => 'Ms. Sameeda Parveen',
            'parent_id' => $ceo->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Tier 5: Departments & Section Teams (linked to Tier 4 Parent Branch Heads)
        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'Administration & Finance',
            'name' => null,
            'parent_id' => $directorFinance->id,
            'members' => [
                ['name' => 'Mr. Sohail Akash', 'role' => 'Senior Admin Officer'],
                ['name' => 'Mr. Karim Hayat', 'role' => 'Finance Officer'],
                ['name' => 'Mr. Raheel Iqbal', 'role' => 'Public Relations Officer'],
                ['name' => 'Mr. Kamal Hussain', 'role' => 'Operations Officer'],
                ['name' => 'Ms. Madeeha Haider', 'role' => 'Human Resources Officer'],
                ['name' => 'Ms. Bibi Dilshad Begum', 'role' => 'Receptionist'],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'Support Staff',
            'name' => null,
            'parent_id' => $directorFinance->id,
            'members' => [
                ['name' => 'Mr. Qadir Shah', 'role' => 'Driver'],
                ['name' => 'Mr. Muzaffar Uddin', 'role' => 'Watchman'],
                ['name' => 'Ms. Bibi Nama', 'role' => 'Aaya'],
                ['name' => 'Mr. Naeem Akhtar', 'role' => 'Technician'],
                ['name' => 'Mr. Noor Ud Din', 'role' => 'Driver'],
                ['name' => 'Syed Azmat Ali Shah', 'role' => 'Technician'],
                ['name' => 'Mr. Sherdil', 'role' => 'Watchman'],
                ['name' => 'Ms. Amina Qadir', 'role' => 'Care Giver'],
                ['name' => 'Ms. Saleeqa', 'role' => 'Admin Assistant'],
                ['name' => 'Mr. Maqsad', 'role' => 'Driver'],
                ['name' => 'Razia Bano', 'role' => 'Aaya'],
                ['name' => 'Bibi Hasina', 'role' => 'Aaya'],
                ['name' => 'Ms. Rashma', 'role' => 'Aaya'],
            ],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'Senior Section',
            'name' => null,
            'parent_id' => $principal->id,
            'members' => [
                ['name' => 'Mr. Altaf Husain', 'role' => 'Islamiyat Lecturer'],
                ['name' => 'Ms. Ambreen Jabeen', 'role' => 'Chemistry Lecturer'],
                ['name' => 'Mr. Asif Khan', 'role' => 'Mathematics Teacher'],
                ['name' => 'Mr. Kamran Abbas', 'role' => 'English Lecturer'],
                ['name' => 'Ms. Sana Ali Rashid', 'role' => 'Biology Lecturer'],
                ['name' => 'Ms. Shagufta Zehra', 'role' => 'English Lecturer'],
                ['name' => 'Ms. Shumaila Baig', 'role' => 'Physics Lecturer'],
                ['name' => 'Mr. Sibtain Ali', 'role' => 'Computer Lecturer'],
                ['name' => 'Mr. Asif Ali Durdan But', 'role' => 'Physics Lecturer'],
                ['name' => 'Ms. Ambreena', 'role' => 'Lab Technician'],
                ['name' => 'Mr. Manzoor Alam', 'role' => 'Urdu Teacher'],
                ['name' => 'Mr. Abdul Salam', 'role' => 'Health & Physical Education'],
                ['name' => 'Ms. Rowshan', 'role' => 'Chemistry Lecturer'],
                ['name' => 'Mr. Liaqat Hussain', 'role' => 'IT Person'],
            ],
            'sort_order' => 3,
            'is_active' => true,
        ]);

        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'Middle Section',
            'name' => null,
            'subtitle' => 'Middle Section Head & MSP Project Coordinator',
            'parent_id' => $principal->id,
            'members' => [
                ['name' => 'Mr. Akram Ali Shah', 'role' => 'Mathematics Teacher'],
                ['name' => 'Ms. Fouzia Khanum', 'role' => 'Urdu Teacher'],
                ['name' => 'Ms. Shahzadi Qadin', 'role' => 'Urdu Teacher'],
                ['name' => 'Ms. Kiran Sardar', 'role' => 'Biology Teacher'],
                ['name' => 'Ms. Shams Alia', 'role' => 'Math Teacher'],
                ['name' => 'Ms. Kaneez Sughura', 'role' => 'General Teacher'],
                ['name' => 'Ms. Nosheen Bano', 'role' => 'Pakistan Studies Teacher'],
                ['name' => 'Ms. Musarrat Shah', 'role' => 'Islamic Studies Teacher'],
                ['name' => 'Ms. Shori Gul', 'role' => 'Teacher'],
                ['name' => 'Mr. Sadiq Allam', 'role' => 'Computer Teacher'],
                ['name' => 'Ms. Shazia', 'role' => 'Biology Teacher'],
                ['name' => 'Mr. Mueez Karm', 'role' => 'Pakistan Studies Teacher'],
                ['name' => 'Ms. Asifa Iqbal', 'role' => 'English Teacher'],
                ['name' => 'Ms. Salima Jabeen', 'role' => 'Computer Teacher'],
                ['name' => 'Mr. Zahid Hussain', 'role' => 'Urdu Lecturer'],
                ['name' => 'Mr. Mueez Karim', 'role' => 'Pakistan Studies Lecturer'],
            ],
            'sort_order' => 4,
            'is_active' => true,
        ]);

        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'Primary Section',
            'name' => null,
            'parent_id' => $principal->id,
            'members' => [
                ['name' => 'Ms. Ashia Karim', 'role' => 'General Teacher'],
                ['name' => 'Ms. Dilshad Bano', 'role' => 'General Teacher'],
                ['name' => 'Ms. Hina Sardar', 'role' => 'General Teacher'],
                ['name' => 'Ms. Bibi Jamila', 'role' => 'General Teacher'],
                ['name' => 'Ms. Rozina Parveen', 'role' => 'General Teacher'],
                ['name' => 'Ms. Malika Hussun', 'role' => 'Primary Teacher'],
                ['name' => 'Ms. Nasima Shahoon', 'role' => 'Math Teacher'],
                ['name' => 'Ms. Nighat Ehsan', 'role' => 'Chinese Language Teacher'],
                ['name' => 'Ms. Rahima Ali', 'role' => 'Computer Science Teacher'],
                ['name' => 'Ms. Salma', 'role' => 'General Teacher'],
                ['name' => 'Ms. Shahida Sultan', 'role' => 'Urdu Teacher'],
                ['name' => 'Mr. Zulfiqar Ali', 'role' => 'Computer Science Teacher'],
                ['name' => 'Ms. Azra', 'role' => 'Librarian'],
                ['name' => 'Ms. Shehnaz Bibi', 'role' => 'General Teacher'],
                ['name' => 'Mr. Nizam', 'role' => 'Music Teacher'],
            ],
            'sort_order' => 5,
            'is_active' => true,
        ]);

        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'ECD / Montessori',
            'name' => null,
            'parent_id' => $principal->id,
            'members' => [
                ['name' => 'Ms. Maryam Islam', 'role' => 'Montessori Directress'],
                ['name' => 'Ms. Shabo Rani', 'role' => 'Montessori Directress'],
                ['name' => 'Ms. Tasneem', 'role' => 'ECD Teacher'],
                ['name' => 'Ms. Naheed Akhtar', 'role' => 'General Teacher'],
                ['name' => 'Ms. Shama Kiran', 'role' => 'Assistant Teacher'],
                ['name' => 'Ms. Nilofar Naz', 'role' => 'Assistant ECD Teacher'],
                ['name' => 'Ms. Rasheeda Bano', 'role' => 'Assistant Teacher'],
                ['name' => 'Ms. Samina Zafar', 'role' => 'Shadow Teacher'],
                ['name' => 'Ms. Shahina Musa', 'role' => 'Assistant Teacher'],
                ['name' => 'Ms. Rubina Bano', 'role' => 'Daycare Teacher'],
                ['name' => 'Ms. Nazia Ahmed', 'role' => 'Daycare Assistant Teacher'],
                ['name' => 'Mr. Touqeer', 'role' => 'Music Teacher'],
                ['name' => 'Ms. Kaleem Firdous', 'role' => 'Health & Physical Education (PT)'],
                ['name' => 'Ms. Maryam', 'role' => 'Assistant Teacher'],
                ['name' => 'Ms. Shaista Bano', 'role' => 'Montessori Directress'],
                ['name' => 'Ms. Mahi Parveen', 'role' => 'General Teacher'],
            ],
            'sort_order' => 6,
            'is_active' => true,
        ]);

        OrganogramNode::create([
            'tier' => OrganogramNode::TIER_MANAGEMENT,
            'role' => 'Rehabilitation Centre Team',
            'name' => null,
            'parent_id' => $rehabCoordinator->id,
            'members' => [
                ['name' => 'Chandmukhi', 'role' => 'IST Head'],
                ['name' => 'Rubina Shaheen', 'role' => 'Rehabilitation Supervisor'],
                ['name' => 'Faheem Dad', 'role' => 'Physiotherapist'],
                ['name' => 'Fariha', 'role' => 'Occupational Therapist'],
                ['name' => 'Karishma', 'role' => 'Speech Therapist'],
                ['name' => 'Farzana', 'role' => 'Occupational Therapy Trainer'],
                ['name' => 'Shahmina', 'role' => 'Speech Therapy Trainer'],
                ['name' => 'Roza Jabeen', 'role' => 'Behaviour Therapist'],
                ['name' => 'Kausar Bano', 'role' => 'Physio Trainer'],
                ['name' => 'Saira Aslam', 'role' => 'Skill Class Teacher'],
                ['name' => 'Aneela Bano', 'role' => 'School Readiness Teacher'],
                ['name' => 'Zahida Begum', 'role' => 'School Readiness Teacher'],
                ['name' => 'Dr. Fareeha Zehra', 'role' => 'Physiotherapist'],
            ],
            'sort_order' => 7,
            'is_active' => true,
        ]);
    }
}
