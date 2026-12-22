<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use Illuminate\Database\Seeder;

class GalleryCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Campus & Classrooms',
                'slug' => 'campus-classrooms',
                'description' => 'Modern inclusive learning spaces, specialized sensory rooms, and academic infrastructure.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Rehabilitation & Therapies',
                'slug' => 'rehabilitation-therapies',
                'description' => 'Clinical physiotherapy, occupational therapy, and speech and language sessions in progress.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Inclusive Education',
                'slug' => 'inclusive-education',
                'description' => 'Montessori foundation early learning and mainstream inclusive secondary education with AKU-EB.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Events & Co-Curricular',
                'slug' => 'events-co-curricular',
                'description' => 'Sports day, science exhibitions, national day commemorations, and student cultural performances.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            GalleryCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
