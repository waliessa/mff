<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            SliderSeeder::class,
            NavigationSeeder::class,
            ProgramSeeder::class,
            ImpactMetricSeeder::class,
            ImpactStorySeeder::class,
            InvolvementOpportunitySeeder::class,
            LatestInsightSeeder::class,
            LatestUpdateSeeder::class,
            PartnerSeeder::class,
            AboutPageSeeder::class,
            VolunteerSeeder::class,
            PostSeeder::class,
            CustomPageSeeder::class,
            DownloadSeeder::class,
            TrainingSeeder::class,
        ]);
    }
}
