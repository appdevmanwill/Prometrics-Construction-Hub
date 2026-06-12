<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            [
                'title' => 'Eko Atlantic Office Complex',
                'slug' => 'eko-atlantic-office-complex',
                'category' => 'Commercial',
                'description' => 'A state-of-the-art office complex featuring sustainable cooling systems and glass-facade engineering.',
                'location' => 'Victoria Island, Lagos',
                'image_path' => 'images/project1.png',
                'status' => 'Completed',
            ],
            [
                'title' => 'Lekki Residential Villa',
                'slug' => 'lekki-residential-villa',
                'category' => 'Residential',
                'description' => 'Luxury 5-bedroom villa with automated systems and premium finishing.',
                'location' => 'Lekki Phase 1, Lagos',
                'image_path' => 'images/project2.png',
                'status' => 'Completed',
            ],
            [
                'title' => 'Abuja Industrial Park',
                'slug' => 'abuja-industrial-park',
                'category' => 'Industrial',
                'description' => 'Large-scale warehouse and logistics hub with heavy-duty structural framing.',
                'location' => 'Gwagwalada, Abuja',
                'image_path' => 'images/project3.png',
                'status' => 'In Progress',
            ],
        ] as $project) {
            \App\Models\Project::updateOrCreate(
                ['slug' => $project['slug']],
                $project
            );
        }
    }
}
