<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'title' => 'Général',
                'description' => 'Discussions générales sur tous les sujets.',
                'slug' => 'general',
                'color' => '#3b82f6', // Blue
                'order' => 1,
            ],
            [
                'title' => 'Emploi & Carrière',
                'description' => 'Conseils pour votre recherche d\'emploi, CV, et entretiens.',
                'slug' => 'emploi-carriere',
                'color' => '#10b981', // Emerald
                'order' => 2,
            ],
            [
                'title' => 'Entraide Technique',
                'description' => 'Questions techniques, développement, IT.',
                'slug' => 'entraide-technique',
                'color' => '#f59e0b', // Amber
                'order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\ForumCategory::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
