<?php

namespace Database\Seeders;

use App\Models\Alumni;
use Illuminate\Database\Seeder;

class AlumniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alumni = [
            [
                'name' => 'Dr. Shagoofa',
                'photo' => 'images/alumni/dr-shagoofa.jpg',
                'profession' => 'Dentist (BDS, IMDC)',
                'institution' => 'Rehman Hospital Islamabad',
                'batch' => 'MFF Alumna',
                'story' => "My name is Shagoofa and I'm a doctor by profession. I have completed my BDS from IMDC and currently working as a dentist at Rehman Hospital Islamabad. It was an excellent experience for me to study at Mehnaz Fatima Foundation, and I believe that it was the best place for me to develop academically. In addition to my academic success, MFF gave me lasting friendships and some of my fondest memories. Throughout my life, it has taught me true strength and enabled me to reach my goals regardless of what obstacles stand in my way.",
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Amal Arif',
                'photo' => 'images/alumni/amal-arif.jpg',
                'profession' => 'YES Exchange Scholar',
                'institution' => 'Kennedy-Lugar YES Program',
                'batch' => '2021–2022',
                'story' => 'Amal Arif has been selected Kennedy-Lugar Youth Exchange and Study (YES) program 2021-2022',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Sara Noor',
                'photo' => null,
                'profession' => 'Student',
                'institution' => 'AKHSS Hunza',
                'batch' => 'MFF Alumna',
                'story' => "As a student of Mehnaz Fatima school I will never forget the love and care of my great teachers who build my confidence and my skills Mehnaz Fatima school is one of the best school in Gilgit Baltistan and I was lucky to get chance to study in this school. 'I will never forget this school at any stage of my life' God bless you all",
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Siraj Alam',
                'photo' => null,
                'profession' => 'Student',
                'institution' => 'AKHSS Gilgit',
                'batch' => 'MFF Alumnus',
                'story' => 'I am Siraj and studying in Mehnaz Fatima school from ECD. before leaving this school I want to say that i will remember this school every time I am just because of this school .This school able me to compete with other students and chance to admit in AKHSS Gilgit',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($alumni as $record) {
            Alumni::updateOrCreate(
                ['name' => $record['name']],
                $record
            );
        }
    }
}
