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

        $nodes = [
            // Tier 1: Patrons
            [
                'tier' => OrganogramNode::TIER_PATRONS,
                'tier_name' => 'Patrons',
                'role' => 'Patron',
                'name' => 'Dr. Zeba Asisali Rasmussen',
                'subtitle' => null,
                'avatar' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'tier' => OrganogramNode::TIER_PATRONS,
                'tier_name' => 'Patrons',
                'role' => 'Patron',
                'name' => 'Mr. Steve Rasmussen',
                'subtitle' => null,
                'avatar' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'tier' => OrganogramNode::TIER_PATRONS,
                'tier_name' => 'Patrons',
                'role' => 'Patron',
                'name' => 'Dr. Aziz Ali Mohammad',
                'subtitle' => null,
                'avatar' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],

            // Tier 2: Board of Directors (BoDs)
            [
                'tier' => OrganogramNode::TIER_BOD,
                'tier_name' => 'Board of Directors',
                'role' => 'Board of Director',
                'name' => 'Dr. Zeba Asisali Rasmussen',
                'subtitle' => null,
                'avatar' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'tier' => OrganogramNode::TIER_BOD,
                'tier_name' => 'Board of Directors',
                'role' => 'Board of Director',
                'name' => 'Mr. Steve Rasmussen',
                'subtitle' => null,
                'avatar' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'tier' => OrganogramNode::TIER_BOD,
                'tier_name' => 'Board of Directors',
                'role' => 'Board of Director',
                'name' => 'Dr. Aziz Ali Mohammad',
                'subtitle' => null,
                'avatar' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],

            // Tier 3: CEO
            [
                'tier' => OrganogramNode::TIER_CEO,
                'tier_name' => 'Chief Executive Officer',
                'role' => 'CEO',
                'name' => 'Mr. Steve Rasmussen',
                'subtitle' => 'Chief Executive Officer',
                'avatar' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],

            // Tier 4: The 6 Departments directly reporting to CEO
            // 1. Academics
            [
                'tier' => OrganogramNode::TIER_DEPARTMENTS,
                'tier_name' => 'Departments',
                'role' => 'Academics',
                'name' => 'Academic staffs',
                'subtitle' => 'Curriculum & Inclusive Learning',
                'avatar' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            // 2. CICD
            [
                'tier' => OrganogramNode::TIER_DEPARTMENTS,
                'tier_name' => 'Departments',
                'role' => 'CICD',
                'name' => null,
                'subtitle' => 'Community & Child Development',
                'avatar' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            // 3. HR
            [
                'tier' => OrganogramNode::TIER_DEPARTMENTS,
                'tier_name' => 'Departments',
                'role' => 'HR',
                'name' => 'HR Faculties',
                'subtitle' => 'Human Resources & Talent',
                'avatar' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            // 4. Admin
            [
                'tier' => OrganogramNode::TIER_DEPARTMENTS,
                'tier_name' => 'Departments',
                'role' => 'Admin',
                'name' => 'Admin Faculties',
                'subtitle' => 'Operations & Administration',
                'avatar' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            // 5. Finance
            [
                'tier' => OrganogramNode::TIER_DEPARTMENTS,
                'tier_name' => 'Departments',
                'role' => 'Finance',
                'name' => 'Finance Faculties',
                'subtitle' => 'Accounts & Financial Audits',
                'avatar' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            // 6. IT
            [
                'tier' => OrganogramNode::TIER_DEPARTMENTS,
                'tier_name' => 'Departments',
                'role' => 'IT',
                'name' => 'IT Faculties',
                'subtitle' => 'Information Technology & Systems',
                'avatar' => null,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($nodes as $data) {
            OrganogramNode::create($data);
        }
    }
}
