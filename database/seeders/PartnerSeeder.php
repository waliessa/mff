<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $partners = [
            [
                'name' => 'HABA',
                'logo' => 'images/partners/haba.svg',
                'website_url' => 'https://www.haba.de',
                'description' => 'German educational toys, games, and school furniture specialist.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'GROUPE all',
                'logo' => 'images/partners/groupe-all.svg',
                'website_url' => 'https://www.groupeall.fr',
                'description' => 'Healthcare and community optical care network supporting inclusive vision screening.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'EVO',
                'logo' => 'images/partners/evo.svg',
                'website_url' => 'https://evo.com',
                'description' => 'Global community and youth development partner.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Canéva',
                'logo' => 'images/partners/caneva.svg',
                'website_url' => 'https://caneva.org',
                'description' => 'Sensory integration and rehabilitation learning equipment partner.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'IDruide',
                'logo' => 'images/partners/idruide.svg',
                'website_url' => 'https://idruide.com',
                'description' => 'Digital education platform and classroom technology solutions provider.',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(
                ['name' => $partner['name']],
                $partner
            );
        }
    }
}
