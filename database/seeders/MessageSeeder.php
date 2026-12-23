<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            [
                'title' => 'Message from the Patron',
                'slug' => 'message-from-the-patron',
                'head_name' => 'Dr. Zeba Asisali Rasmussen',
                'designation' => 'Patron & Chairperson, Mehnaz Fatima Foundation',
                'image' => null,
                'message' => '<p>At Mehnaz Fatima Foundation, we believe that every child deserves dignity, compassionate care, and an inclusive environment where their potential can flourish without barriers.</p><p>Since our founding in Gilgit-Baltistan, our mission has centered on uniting quality Montessori and inclusive schooling with evidence-based clinical therapies so that children of all abilities learn, play, and grow side by side.</p>',
                'sort_order' => 1,
                'is_active' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($messages as $data) {
            Message::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
