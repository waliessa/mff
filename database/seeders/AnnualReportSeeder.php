<?php

namespace Database\Seeders;

use App\Models\AnnualReport;
use Illuminate\Database\Seeder;

class AnnualReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reports = [
            [
                'year' => '2021',
                'title' => 'Expansion into new markets and enhanced customer engagement',
                'category' => 'Annual Report',
                'description' => 'Annual progress report outlining program expansion, student inclusion milestones, and stakeholder engagement.',
                'file' => 'annual-reports/mff-annual-report-2021.pdf',
                'external_url' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'year' => '2022',
                'title' => 'Launch of innovative product line and sustainability initiatives',
                'category' => 'Annual Report',
                'description' => 'Comprehensive review of sustainable educational curricula, rehabilitation center initiatives, and community impact.',
                'file' => 'annual-reports/mff-annual-report-2022.pdf',
                'external_url' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'year' => '2023',
                'title' => 'Record revenue growth and increased employee satisfaction',
                'category' => 'Annual Report',
                'description' => 'Financial and operational governance report detailing donor fund allocation, capacity building, and educator training.',
                'file' => 'annual-reports/mff-annual-report-2023.pdf',
                'external_url' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'year' => '2024',
                'title' => 'Strengthening partnerships and community outreach programs',
                'category' => 'Annual Report',
                'description' => 'Strategic governance report covering national and international collaborative alliances and community outreach reach.',
                'file' => 'annual-reports/mff-annual-report-2024.pdf',
                'external_url' => null,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'year' => '2025',
                'title' => 'Investment in technology and digital transformation',
                'category' => 'Annual Report',
                'description' => 'Modernization roadmap, assistive technology integration in classrooms, and transparency auditing framework.',
                'file' => 'annual-reports/mff-annual-report-2025.pdf',
                'external_url' => null,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($reports as $data) {
            AnnualReport::updateOrCreate(
                ['year' => $data['year'], 'title' => $data['title']],
                $data
            );
        }
    }
}
